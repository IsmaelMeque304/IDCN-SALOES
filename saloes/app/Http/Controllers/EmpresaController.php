<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use Illuminate\Support\Facades\Auth;

class EmpresaController extends Controller
{

    private function empresaAtiva()
    {
        $empresa = Empresa::where('usuarios_id', auth()->id())->first();
        return $empresa && $empresa->status === 'ativa';
    }

    public function index()
    {
        $usuarioId = Auth::id();
        $empresas = Empresa::where('usuarios_id', $usuarioId)->get();
        return response()->json($empresas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string'
        ]);

        $empresa = Empresa::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'usuarios_id' => Auth::id()
        ]);



        return response()->json([
            'message' => 'Empresa criada com sucesso!',
            'data' => $empresa
        ], 201);
    }

    public function show($id)
    {
        $empresa = Empresa::where('id', $id)
            ->where('usuarios_id', Auth::id())
            ->firstOrFail();

        return response()->json($empresa);
    }

    public function update(Request $request, $id)
    {
        $empresa = Empresa::where('id', $id)
            ->where('usuarios_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'nome' => 'required|string|max:100',
            'descricao' => 'nullable|string'
        ]);

        $empresa->update($request->only(['nome', 'descricao']));

        return response()->json([
            'message' => 'Empresa atualizada com sucesso!',
            'data' => $empresa
        ]);
    }

    public function destroy($id)
    {
        $empresa = Empresa::where('id', $id)
            ->where('usuarios_id', Auth::id())
            ->firstOrFail();

        $empresa->delete();

        return response()->json(['message' => 'Empresa removida com sucesso.']);
    }

    public function listarPendentes()
    {
        $empresas = Empresa::where('status', 'pendente')->get();
        return response()->json($empresas);
    }

    public function aprovar($id)
    {
        $empresa = Empresa::findOrFail($id);
        $empresa->status = 'ativa';
        $empresa->save();

        return response()->json(['message' => 'Empresa aprovada com sucesso.']);
    }

    public function rejeitar($id)
    {
        $empresa = Empresa::findOrFail($id);
        $empresa->status = 'rejeitada';
        $empresa->save();

        return response()->json(['message' => 'Empresa rejeitada com sucesso.']);
    }

    public function minhaEmpresa()
    {
        $empresa = Empresa::where('usuarios_id', Auth::id())->first();

        if (!$empresa) {
            return response()->json(['message' => 'Nenhuma empresa cadastrada.'], 404);
        }

        return response()->json([
            'message' => 'Empresa vinculada ao usuário logado.',
            'empresa' => $empresa
        ]);
    }
}
