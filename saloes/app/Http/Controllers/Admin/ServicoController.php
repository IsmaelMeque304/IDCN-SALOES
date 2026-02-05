<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servico;
use App\Models\Salao;
use App\Models\Empresa;
use App\Models\ServicoImagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ServicoController extends Controller
{
    public function index()
    {
        $empresa = Empresa::where('usuarios_id', auth()->id())->first();
        $saloes = Salao::where('empresa_id', $empresa->id)->get();
        $servicos = Servico::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->with('salao')->paginate(10);

        return view('admin.servicos.index', compact('servicos', 'saloes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salao_id' => 'required|exists:saloes,id',
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'duracao' => 'required|integer|min:1',
            'fotos.*' => 'nullable|image|mimes:jpg,jpeg,png',
            'imagem_destaque' => 'nullable|integer'
        ]);

        DB::beginTransaction();

        try {
            $servico = Servico::create($validated);

            // Salvar imagens
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $foto) {
                    $path = $foto->store("servicos/{$servico->id}", 'public');

                    ServicoImagem::create([
                        'id_servicos' => $servico->id,
                        'imagem_url' => "storage/{$path}",
                        'destaque' => $request->imagem_destaque == $index
                    ]);
                }
            }

            DB::commit();
            return response()->json([
                'message' => 'Serviço criado com sucesso!',
                'data' => $servico
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao criar serviço: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao criar serviço: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Servico $servico)
{
    $validated = $request->validate([
        'salao_id' => 'required|exists:saloes,id',
        'nome' => 'required|string|max:100',
        'descricao' => 'nullable|string',
        'preco' => 'required|numeric|min:0',
        'duracao' => 'required|integer|min:1',
        'fotos.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'imagem_destaque' => 'nullable'
    ]);

    DB::beginTransaction();

    try {
        $servico->update($validated);

        $newDestaqueId = null;

        // Se for imagem existente (numérico)
        if ($request->filled('imagem_destaque') && is_numeric($request->imagem_destaque)) {
            $imagemExistente = $servico->imagens()->where('id', $request->imagem_destaque)->first();
            if ($imagemExistente) {
                $imagemExistente->update(['destaque' => 1]);
                $newDestaqueId = $imagemExistente->id;
            }
        }

        // Salvar novas imagens
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $foto) {
                $path = $foto->store("servicos/{$servico->id}", 'public');

                // Detectar se essa imagem é o destaque (ex: new_0, new_1...)
                $isDestaque = $request->imagem_destaque === "new_{$index}";

                $novaImagem = ServicoImagem::create([
                    'id_servicos' => $servico->id,
                    'imagem_url' => "storage/{$path}",
                    'destaque' => $isDestaque,
                ]);

                if ($isDestaque && $novaImagem && $novaImagem->id) {
                    $newDestaqueId = $novaImagem->id;
                }
            }
        }

        // Zera outras imagens
        if ($newDestaqueId) {
            $servico->imagens()
                ->where('id', '!=', $newDestaqueId)
                ->update(['destaque' => 0]);
        }

        DB::commit();

        return response()->json([
            'message' => 'Serviço atualizado com sucesso!',
            'data' => $servico
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Erro ao atualizar serviço: ' . $e->getMessage());
        return response()->json([
            'message' => 'Erro ao atualizar serviço: ' . $e->getMessage()
        ], 500);
    }
}

    
    public function destroy(Servico $servico)
    {
        try {
            // Excluir imagens do storage
            foreach ($servico->imagens as $imagem) {
                $path = str_replace('storage/', '', $imagem->imagem_url);
                Storage::disk('public')->delete($path);
            }

            $servico->delete();
            return response()->json([
                'message' => 'Serviço excluído com sucesso!'
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao excluir serviço: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao excluir serviço: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Servico $servico)
    {
        try {
            $servico->load(['salao', 'imagens']);
            
            // Verifica se o serviço pertence a um salão da empresa do usuário
            $empresa = Empresa::where('usuarios_id', auth()->id())->first();
            if (!$empresa || $servico->salao->empresa_id !== $empresa->id) {
                return response()->json([
                    'message' => 'Serviço não encontrado'
                ], 404);
            }

            return response()->json([
                'id' => $servico->id,
                'nome' => $servico->nome,
                'descricao' => $servico->descricao,
                'preco' => $servico->preco,
                'duracao' => $servico->duracao,
                'salao_id' => $servico->salao_id,
                'salao' => [
                    'id' => $servico->salao->id,
                    'nome' => $servico->salao->nome
                ],
                'imagens' => $servico->imagens->map(function($imagem) {
                    return [
                        'id' => $imagem->id,
                        'imagem_url' => asset($imagem->imagem_url),
                        'destaque' => $imagem->destaque
                    ];
                })
            ]);
        } catch (\Exception $e) {
            Log::error('Erro ao carregar serviço: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erro ao carregar serviço: ' . $e->getMessage()
            ], 500);
        }
    }
} 