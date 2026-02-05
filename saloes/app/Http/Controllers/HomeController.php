<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Salao;
use App\Models\Empresa;
use App\Models\Servico;

class HomeController extends Controller
{
    public function index()
    {
        try {
            Log::info('Iniciando busca de salões ativos na página inicial');

            // Busca os salões ativos com seus serviços
            $saloes = Salao::with(['empresa', 'imagens', 'servicos'])
                ->join('empresa', 'saloes.empresa_id', '=', 'empresa.id')
                ->where('empresa.status', 'ativa')
                ->select('saloes.*')
                ->take(6)
                ->get();

            Log::info('Total de salões encontrados: ' . $saloes->count());

            // Formata os dados dos salões
            $featuredSalons = $saloes->map(function ($salao) {
                $firstImage = null;

                if ($salao->imagens->isNotEmpty()) {
                    // Se houver imagem com destaque = 1, pega essa
                    $destaque = $salao->imagens->firstWhere('destaque', 1);
                    $firstImage = $destaque ? $destaque->imagem_url : $salao->imagens->first()->imagem_url;
                }

                // Pega os 1 primeiros serviços do salão
                $servicos = $salao->servicos()
                    ->orderBy('preco', 'asc')
                    ->take(1)
                    ->get();

                // Calcula o preço mínimo dos serviços
                $precoMinimo = $salao->servicos()->min('preco') ?? 0;

                return [
                    'id' => $salao->id,
                    'name' => $salao->nome,
                    'description' => $salao->descricao,
                    'image_url' => $firstImage ? asset($firstImage) : asset('images/default-salon.jpg'),
                    'cidade' => $salao->cidade,
                    'telefone' => $salao->telefone,
                    'servicos' => $servicos->map(function($servico) {
                        return [
                            'nome' => $servico->nome,
                            'preco' => $servico->preco
                        ];
                    })->toArray(),
                    'preco_minimo' => $precoMinimo
                ];
            })->toArray();

            Log::info('Salões formatados para exibição: ' . count($featuredSalons));

            return view('home', compact('featuredSalons'));
        } catch (\Exception $e) {
            Log::error('Erro ao buscar salões: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return view('home', ['featuredSalons' => []]);
        }
    }
}
