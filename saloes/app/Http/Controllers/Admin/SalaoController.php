<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\SalaoInterface;
use App\Models\Salao;
use App\Models\Empresa;
use App\Models\Horario;
use App\Models\SalaoImagem;
use App\Models\Comodidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Response;
use App\Traits\SalaoTrait;
use Illuminate\Support\Facades\Auth;

class SalaoController extends Controller implements SalaoInterface
{
    use SalaoTrait;

    public function index()
    {
        $admin = Auth::user();
        $empresa = Empresa::where('usuarios_id', $admin->id)->first();
        $saloes = Salao::where('empresa_id', $empresa->id)->paginate(8);
        return view('admin.saloes.index', compact('saloes'));
    }

    public function create()
    {
        return view('admin.saloes.form');
    }

    public function store(Request $request)
    {
        try {
            $user = auth()->user();
            if (!$user) {
                return response()->json(['message' => 'Usuário não autenticado'], 401);
            }

            $empresa = Empresa::where('usuarios_id', $user->id)->first();
            if (!$empresa) {
                return response()->json(['message' => 'Empresa não encontrada para o usuário ID ' . $user->id], 404);
            }

            $validated = $this->validateSalonRequest($request);
            $validated['empresa_id'] = $empresa->id;
            
            DB::beginTransaction();

            $salao = Salao::create($validated);

            // Salvar horários
            if ($request->has('horario_funcionamento')) {
                foreach ($request->horario_funcionamento as $dia => $horarios) {
                    if (!empty($horarios['abre']) && !empty($horarios['fecha'])) {
                        Horario::create([
                            'saloes_id' => $salao->id,
                            'dia_semana' => $dia,
                            'hora_abertura' => $horarios['abre'],
                            'hora_fechamento' => $horarios['fecha'],
                        ]);
                    }
                }
            }

            // Buscar os IDs das comodidades a partir dos slugs recebidos
            if ($request->has('comodidades')) {
                $ids = Comodidade::whereIn('slug', $request->input('comodidades'))->pluck('id')->toArray();
                $salao->comodidades()->sync($ids);
            }

            // Salvar imagens
            if ($request->hasFile('fotos')) {
                foreach ($request->file('fotos') as $index => $foto) {
                    $path = $foto->store("saloes/{$salao->id}", 'public');

                    SalaoImagem::create([
                        'saloes_id' => $salao->id,
                        'imagem_url' => "storage/{$path}",
                        'destaque' => $request->imagem_destaque === "new_{$index}"
                    ]);
                }
            }

            DB::commit();
            $this->logSalonOperation('created', $salao->id, $validated);
            
            return response()->json([
                'message' => 'Salão criado com sucesso!',
                'data' => $salao
            ], Response::HTTP_CREATED);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if (str_contains($e->getMessage(), 'email_UNIQUE')) {
                return response()->json([
                    'message' => 'Este email já está cadastrado para outro salão. Por favor, use um email diferente.'
                ], 422);
            }
            return response()->json([
                'message' => 'Erro ao salvar salão: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao salvar salão: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Erro ao salvar salão: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit(Salao $salao)
    {
        $salao->load('comodidades');
        $comodidadesAgrupadas  = \App\Models\Comodidade::all()->groupBy('categoria');

        return view('admin.saloes.form', compact('salao', 'comodidadesAgrupadas'));
    }

    public function update(Request $request, $id)
    {
        $salao = $this->getSalon($id);
        $validated = $this->validateSalonRequest($request);
        
        DB::beginTransaction();

        try {
            $salao->update($validated);

            // Atualizar horários
            Horario::where('saloes_id', $salao->id)->delete();
            if ($request->has('horario_funcionamento')) {
                foreach ($request->horario_funcionamento as $dia => $horarios) {
                    if (!empty($horarios['abre']) && !empty($horarios['fecha'])) {
                        Horario::create([
                            'saloes_id' => $salao->id,
                            'dia_semana' => $dia,
                            'hora_abertura' => $horarios['abre'],
                            'hora_fechamento' => $horarios['fecha'],
                        ]);
                    }
                }
            }

            // Atualizar comodidades
            if ($request->has('comodidades')) {
                $ids = Comodidade::whereIn('slug', $request->input('comodidades'))->pluck('id')->toArray();
                $salao->comodidades()->sync($ids);
            } else {
                $salao->comodidades()->detach();
            }

            DB::commit();
            $this->logSalonOperation('updated', $salao->id, $validated);
            return response()->json([
                'message' => 'Salão atualizado com sucesso!',
                'data' => $salao
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao atualizar salão: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'message' => 'Erro ao atualizar salão: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $salao = $this->getSalon($id);
        $salao->delete();
        
        $this->logSalonOperation('deleted', $salao->id);
        
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function show($id)
    {
        $salao = $this->getSalon($id);
        $salao->load(['imagens', 'comodidades', 'horarios']);

        // Agrupar comodidades por categoria
        $comodidadesAgrupadas = \App\Models\Comodidade::all()->groupBy('categoria');
        $comodidadesFormatadas = [];

        foreach ($comodidadesAgrupadas as $categoria => $items) {
            $comodidadesFormatadas[] = [
                'nome' => $categoria,
                'icone' => $this->getCategoriaIcon($categoria),
                'items' => $items->map(function ($item) use ($salao) {
                    return [
                        'nome' => $item->nome,
                        'slug' => $item->slug,
                        'icone' => $item->icone,
                        'selected' => $salao->comodidades->contains('id', $item->id)
                    ];
                })
            ];
        }

        return response()->json([
            'nome' => $salao->nome,
            'descricao' => $salao->descricao,
            'telefone' => $salao->telefone,
            'email' => $salao->email,
            'logradouro' => $salao->endereco,
            'bairro' => $salao->bairro,
            'cidade' => $salao->cidade,
            'estado' => $salao->estado,
            'latitude' => $salao->latitude,
            'longitude' => $salao->longitude,
            'horario_funcionamento' => $salao->horarios->map(function ($horario) {
                return [
                    'dia' => $horario->dia_semana,
                    'abertura' => $horario->hora_abertura,
                    'fechamento' => $horario->hora_fechamento
                ];
            }),
            'comodidades' => $comodidadesFormatadas,
            'imagens' => $salao->imagens->map(function ($imagem) {
                return [
                    'id' => $imagem->id,
                    'imagem_url' => url($imagem->imagem_url),
                    'destaque' => $imagem->destaque
                ];
            })
        ]);
    }

    private function getCategoriaIcon($categoria)
    {
        return match ($categoria) {
            'Infraestrutura' => 'business',
            'Pagamento' => 'payments',
            'Serviços' => 'room_service',
            'Ambiente' => 'style',
            default => 'star'
        };
    }

    public function listarAtivos()
    {
        try {
            Log::info('Buscando salões ativos');
            
            $saloes = Salao::with(['imagens'])
                ->where('ativo', true)
                ->limit(3)
                ->get();

            Log::info('Salões encontrados: ' . $saloes->count());

            $saloesFormatados = $saloes->map(function($salao) {
                $imagem = $salao->imagens->first();
                Log::info('Salão: ' . $salao->nome . ' - Imagem: ' . ($imagem ? 'Sim' : 'Não'));
                
                return [
                    'id' => $salao->id,
                    'name' => $salao->nome,
                    'description' => $salao->descricao,
                    'image_url' => $imagem ? url($imagem->imagem_url) : asset('images/default-salon.jpg')
                ];
            });

            return response()->json($saloesFormatados);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar salões: ' . $e->getMessage());
            return response()->json([], 500);
        }
    }

    public function testarSalons()
    {
        try {
            Log::info('Iniciando teste de salões');
            
            // Verificar conexão com o banco
            if (!DB::connection()->getPdo()) {
                Log::error('Falha na conexão com o banco de dados');
                return response()->json(['error' => 'Falha na conexão com o banco de dados'], 500);
            }
            Log::info('Conexão com o banco estabelecida');

            // Verificar existência das tabelas
            $tabelasExistem = DB::select("SHOW TABLES LIKE 'saloes'");
            if (empty($tabelasExistem)) {
                Log::error('Tabela saloes não existe');
                return response()->json(['error' => 'Tabela(s) necessária(s) não existe(m)'], 404);
            }
            Log::info('Tabela saloes existe');

            // Contar total de salões
            $totalSalons = Salao::count();
            Log::info("Total de salões: {$totalSalons}");

            // Contar salões com empresas ativas
            $activeSalons = Salao::join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->count();
            Log::info("Salões com empresas ativas: {$activeSalons}");

            // Listar colunas das tabelas
            $colunasSalons = DB::select("SHOW COLUMNS FROM saloes");
            $colunasEmpresas = DB::select("SHOW COLUMNS FROM empresa");
            
            Log::info('Colunas da tabela saloes:', ['colunas' => $colunasSalons]);
            Log::info('Colunas da tabela empresa:', ['colunas' => $colunasEmpresas]);

            return response()->json([
                'total_saloes' => $totalSalons,
                'saloes_ativos' => $activeSalons,
                'colunas_saloes' => array_column($colunasSalons, 'Field'),
                'colunas_empresas' => array_column($colunasEmpresas, 'Field')
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao testar salões: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
