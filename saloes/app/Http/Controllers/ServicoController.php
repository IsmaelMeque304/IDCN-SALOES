<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    public function index()
    {
        return response()->json(Servico::with('salao')->get());
    }

    public function show($id)
    {
        return response()->json(Servico::with('salao')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'salao_id' => 'required|exists:saloes,id',
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'duracao' => 'required|integer|min:1'
        ]);
        
        

        $servico = Servico::create($validated);

        return response()->json([
            'message' => 'Serviço cadastrado com sucesso!',
            'data' => $servico,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $servico = Servico::findOrFail($id);

        $validated = $request->validate([
            'salao_id' => 'required|exists:saloes,id',
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0',
            'duracao' => 'required|integer|min:1'
        ]);
        
        

        $servico->update($validated);

        return response()->json([
            'message' => 'Serviço atualizado com sucesso!',
            'data' => $servico
        ]);
    }

    public function destroy($id)
    {
        $servico = Servico::findOrFail($id);
        $servico->delete();

        return response()->json([
            'message' => 'Serviço excluído com sucesso!'
        ]);
    }

    public function fotos($id)
    {
        $servico = Servico::with('imagens')->findOrFail($id);
        return response()->json([
            'fotos' => $servico->imagens->map(function($imagem) {
                return [
                    'url' => asset($imagem->imagem_url)
                ];
            })
        ]);
    }
}
