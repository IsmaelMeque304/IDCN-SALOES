<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Salao;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;

class SalaoController extends Controller
{
    public function index()
    {
        try {
            Log::info('Buscando salões para visualização do cliente');

            $saloes = Salao::with(['empresa', 'imagens'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->select('saloes.*')
                ->paginate(9);

            // Formata os dados dos salões
            $saloes->getCollection()->transform(function ($salao) {
                $firstImage = null;

                if ($salao->imagens->isNotEmpty()) {
                    // Se houver imagem com destaque = 1, pega essa
                    $destaque = $salao->imagens->firstWhere('destaque', 1);
                    $firstImage = $destaque ? $destaque->imagem_url : $salao->imagens->first()->imagem_url;
                }

                // Pega o primeiro serviço ordenado por preço
                $servico = $salao->servicos()
                    ->orderBy('preco', 'asc')
                    ->first();

                return [
                    'id' => $salao->id,
                    'name' => $salao->nome,
                    'description' => $salao->descricao,
                    'image_url' => $firstImage ? asset($firstImage) : asset('images/default-salon.jpg'),
                    'cidade' => $salao->cidade,
                    'telefone' => $salao->telefone,
                    'servicos' => $servico ? [[
                        'nome' => $servico->nome,
                        'preco' => $servico->preco
                    ]] : [],
                    'preco_minimo' => $salao->servicos->min('preco') ?? 0
                ];
            });

            return view('saloes.index', compact('saloes'));
        } catch (\Exception $e) {
            Log::error('Erro ao buscar salões: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Erro ao carregar salões');
        }
    }

    public function show($id)
    {
        try {
            Log::info('Buscando detalhes do salão: ' . $id);

            $salao = Salao::with(['empresa', 'imagens', 'horarios', 'comodidades'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->where('saloes.id', $id)
                ->select('saloes.*')
                ->firstOrFail();

            return response()->json($salao);
        } catch (\Exception $e) {
            Log::error('Erro ao buscar detalhes do salão: ' . $e->getMessage());
            return response()->json(['error' => 'Salão não encontrado'], 404);
        }
    }

    public function detalhes($id)
    {
        try {
            Log::info('Buscando salão para página de detalhes: ' . $id);
    
            $salao = Salao::with(['empresa', 'imagens', 'horarios', 'comodidades', 'servicos'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->where('saloes.id', $id)
                ->select('saloes.*')
                ->firstOrFail();

            Log::info('Salão encontrado: ' . $salao->nome);
            Log::info('Total de serviços: ' . $salao->servicos->count());
    
            // Formatar endereço completo
            $enderecoCompleto = sprintf(
                '%s, %s - %s, %s - %s',
                $salao->endereco,
                $salao->bairro,
                $salao->cidade,
                $salao->estado,
                $salao->cep
            );

            // Formatar imagens
            $imagens = $salao->imagens->map(function($imagem) {
                return [
                    'url' => asset($imagem->imagem_url),
                    'destaque' => $imagem->destaque
                ];
            });

            // Formatar serviços
            $servicos = $salao->servicos->map(function($servico) {
                return [
                    'id' => $servico->id,
                    'nome' => $servico->nome,
                    'descricao' => $servico->descricao,
                    'preco' => $servico->preco,
                    'duracao' => $servico->duracao,
                    'imagem_url' => $servico->imagens->isNotEmpty() ? 
                        asset($servico->imagens->first()->imagem_url) : 
                        asset('images/default-service.jpg')
                ];
            });

            // Formatar comodidades
            $comodidadesAgrupadas = \App\Models\Comodidade::all()->groupBy('categoria');
            $comodidadesFormatadas = [];

            foreach ($comodidadesAgrupadas as $categoria => $items) {
                $comodidadesFormatadas[] = [
                    'nome' => $categoria,
                    'icone' => $this->getCategoriaIcon($categoria),
                    'items' => $items->map(function ($item) use ($salao) {
                        return [
                            'id' => $item->id,
                            'nome' => $item->nome,
                            'slug' => $item->slug,
                            'icone' => $item->icone ?? 'star',
                            'selected' => $salao->comodidades->contains('id', $item->id)
                        ];
                    })->toArray()
                ];
            }

            // Formatar horários
            $horarios = $salao->horarios->map(function($horario) {
                return [
                    'dia' => ucfirst($horario->dia_semana),
                    'abertura' => $horario->hora_abertura,
                    'fechamento' => $horario->hora_fechamento
                ];
            });

            return view('saloes.detalhes', compact(
                'salao', 
                'enderecoCompleto', 
                'imagens', 
                'comodidadesFormatadas',
                'servicos',
                'horarios'
            ));
    
        } catch (\Exception $e) {
            Log::error('Erro ao buscar detalhes do salão para página: ' . $e->getMessage());
            return redirect('/')->with('error', 'Salão não encontrado');
        }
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

    public function buscar(Request $request)
    {
        try {
            Log::info('Iniciando busca de salões', ['filtros' => $request->all()]);
            
            $query = Salao::with(['empresa', 'imagens'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa');

            // Filtros
            if ($request->has('cidade')) {
                $query->where('saloes.cidade', 'like', '%' . $request->cidade . '%');
            }
            if ($request->has('estado')) {
                $query->where('saloes.estado', 'like', '%' . $request->estado . '%');
            }
            if ($request->has('nome')) {
                $query->where('saloes.nome', 'like', '%' . $request->nome . '%');
            }

            $saloes = $query->select('saloes.*')->paginate(12);

            if ($request->wantsJson()) {
                return response()->json($saloes);
            }

            return view('saloes.index', compact('saloes'));
        } catch (\Exception $e) {
            Log::error('Erro ao buscar salões: ' . $e->getMessage());
            if ($request->wantsJson()) {
                return response()->json(['error' => 'Erro ao buscar salões'], 500);
            }
            return redirect()->back()->with('error', 'Erro ao buscar salões');
        }
    }

    public function listarTodos()
    {
        try {
            Log::info('Buscando todos os salões');

            $saloes = Salao::with(['empresa', 'imagens'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->select('saloes.*')
                ->get();

                

            return response()->json($saloes);
        } catch (\Exception $e) {
            Log::error('Erro ao listar todos os salões: ' . $e->getMessage());
            return response()->json(['error' => 'Erro ao listar salões'], 500);
        }
    }

    public function servicos($id)
    {
        // Mesmo carregamento do método detalhes
        try {
            $salao = Salao::with(['empresa', 'imagens', 'horarios', 'comodidades', 'servicos'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->where('saloes.id', $id)
                ->select('saloes.*')
                ->firstOrFail();

            $enderecoCompleto = sprintf(
                '%s, %s - %s, %s - %s',
                $salao->endereco,
                $salao->bairro,
                $salao->cidade,
                $salao->estado,
                $salao->cep
            );

            $imagens = $salao->imagens->map(function($imagem) {
                return [
                    'url' => asset($imagem->imagem_url),
                    'destaque' => $imagem->destaque
                ];
            });

            $servicos = $salao->servicos->map(function($servico) {
                return [
                    'id' => $servico->id,
                    'nome' => $servico->nome,
                    'descricao' => $servico->descricao,
                    'preco' => $servico->preco,
                    'duracao' => $servico->duracao,
                    'imagem_url' => $servico->imagens->isNotEmpty() ? asset($servico->imagens->first()->imagem_url) : asset('images/default-service.jpg')
                ];
            });

            $comodidadesAgrupadas = \App\Models\Comodidade::all()->groupBy('categoria');
            $comodidadesFormatadas = [];
            foreach ($comodidadesAgrupadas as $categoria => $items) {
                $comodidadesFormatadas[] = [
                    'nome' => $categoria,
                    'icone' => $this->getCategoriaIcon($categoria),
                    'items' => $items->map(function ($item) use ($salao) {
                        return [
                            'id' => $item->id,
                            'nome' => $item->nome,
                            'slug' => $item->slug,
                            'icone' => $item->icone ?? 'star',
                            'selected' => $salao->comodidades->contains('id', $item->id)
                        ];
                    })->toArray()
                ];
            }

            $horarios = $salao->horarios->map(function($horario) {
                return [
                    'dia' => ucfirst($horario->dia_semana),
                    'abertura' => $horario->hora_abertura,
                    'fechamento' => $horario->hora_fechamento
                ];
            });

            // Passa uma variável para ativar a aba de serviços
            $abaAtiva = 'servicos';
            return view('saloes.detalhes', compact('salao', 'enderecoCompleto', 'imagens', 'comodidadesFormatadas', 'servicos', 'horarios', 'abaAtiva'));
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Salão não encontrado');
        }
    }

    public function horarios($id)
    {
        // Mesmo carregamento do método detalhes
        try {
            $salao = Salao::with(['empresa', 'imagens', 'horarios', 'comodidades', 'servicos'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->where('saloes.id', $id)
                ->select('saloes.*')
                ->firstOrFail();

            $enderecoCompleto = sprintf(
                '%s, %s - %s, %s - %s',
                $salao->endereco,
                $salao->bairro,
                $salao->cidade,
                $salao->estado,
                $salao->cep
            );

            $imagens = $salao->imagens->map(function($imagem) {
                return [
                    'url' => asset($imagem->imagem_url),
                    'destaque' => $imagem->destaque
                ];
            });

            $servicos = $salao->servicos->map(function($servico) {
                return [
                    'id' => $servico->id,
                    'nome' => $servico->nome,
                    'descricao' => $servico->descricao,
                    'preco' => $servico->preco,
                    'duracao' => $servico->duracao,
                    'imagem_url' => $servico->imagens->isNotEmpty() ? asset($servico->imagens->first()->imagem_url) : asset('images/default-service.jpg')
                ];
            });

            $comodidadesAgrupadas = \App\Models\Comodidade::all()->groupBy('categoria');
            $comodidadesFormatadas = [];
            foreach ($comodidadesAgrupadas as $categoria => $items) {
                $comodidadesFormatadas[] = [
                    'nome' => $categoria,
                    'icone' => $this->getCategoriaIcon($categoria),
                    'items' => $items->map(function ($item) use ($salao) {
                        return [
                            'id' => $item->id,
                            'nome' => $item->nome,
                            'slug' => $item->slug,
                            'icone' => $item->icone ?? 'star',
                            'selected' => $salao->comodidades->contains('id', $item->id)
                        ];
                    })->toArray()
                ];
            }

            $horarios = $salao->horarios->map(function($horario) {
                return [
                    'dia' => ucfirst($horario->dia_semana),
                    'abertura' => $horario->hora_abertura,
                    'fechamento' => $horario->hora_fechamento
                ];
            });

            // Passa uma variável para ativar a aba de horários
            $abaAtiva = 'horarios';
            return view('saloes.detalhes', compact('salao', 'enderecoCompleto', 'imagens', 'comodidadesFormatadas', 'servicos', 'horarios', 'abaAtiva'));
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Salão não encontrado');
        }
    }
}
