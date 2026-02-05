<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Salao;
use App\Models\SalaoImagem;

class SalaoImagemController extends Controller
{
    public function store(Request $request, $id)
    {
        $salao = Salao::findOrFail($id);

        $request->validate([
            'imagem' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'destaque' => 'nullable|boolean'
        ]);

        $path = $request->file('imagem')->store("saloes/{$id}", 'public');

        $imagem = SalaoImagem::create([
            'saloes_id' => $id,
            'imagem_url' => "storage/{$path}",
            'destaque' => $request->input('destaque', false)
        ]);

        return response()->json([
            'message' => 'Imagem adicionada com sucesso!',
            'data' => $imagem
        ], 201);
    }
}
