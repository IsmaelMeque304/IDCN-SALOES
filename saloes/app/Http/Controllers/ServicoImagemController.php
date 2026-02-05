<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServicoImagem;
use App\Models\Servico;
use Illuminate\Support\Facades\Storage;

class ServicoImagemController extends Controller
{
    public function store(Request $request, $id)
    {
        // Verifica se o serviço existe
        $servico = Servico::findOrFail($id);

        // Validação
        $request->validate([
            'imagem' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Armazenar imagem
        $path = $request->file('imagem')->store("servicos/{$id}", 'public');

        // Salvar caminho no banco
        $imagem = ServicoImagem::create([
            'id_servicos' => $id,
            'imagem_url' => "storage/{$path}",
        ]);

        return response()->json([
            'message' => 'Imagem salva com sucesso!',
            'data' => $imagem,
        ], 201);
    }
}
