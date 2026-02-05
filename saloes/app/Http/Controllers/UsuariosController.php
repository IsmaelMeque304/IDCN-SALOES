<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\PapelService;
use Illuminate\Support\Facades\Schema;

class UsuariosController extends Controller
{
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            (new PapelService())->ensureDefaultPapeis(['cliente', 'admin', 'superadmin']);

            $validated = $request->validate([
                'nome' => 'required|string|max:100',
                'email' => 'required|email|unique:usuarios,email',
                'password' => 'required|string|min:4',
                'telefone' => 'required|string|max:20',
                'status' => 'in:ativo,inativo'
            ]);

            $validated['password'] = Hash::make($validated['password']);
            if (Schema::hasColumn('usuarios', 'data_cadastro')) {
                $validated['data_cadastro'] = now();
            }
            if (Schema::hasColumn('usuarios', 'create_at')) {
                $validated['create_at'] = now();
            }

            $usuario = Usuarios::create($validated);

            DB::commit();

            return response()->json([
                'message' => 'Usuário cadastrado com sucesso!',
                'data' => $usuario
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao cadastrar usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        return response()->json([
            'usuarios' => \App\Models\Usuarios::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $usuario = \App\Models\Usuarios::findOrFail($id);

        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:100',
            'email' => 'sometimes|required|email|unique:usuarios,email,' . $id,
            'password' => 'nullable|string|min:6',
            'telefone' => 'sometimes|required|string|max:20',
            'status' => 'in:ativo,inativo'
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if (Schema::hasColumn('usuarios', 'updated_at')) {
            $validated['updated_at'] = now();
        }

        $usuario->update($validated);

        return response()->json([
            'message' => 'Usuário atualizado com sucesso!',
            'data' => $usuario
        ]);
    }

    public function destroy($id)
    {
        $usuario = \App\Models\Usuarios::findOrFail($id);
        $usuario->delete();

        return response()->json(['message' => 'Usuário removido com sucesso.']);
    }

    public function listarPapeis($id)
    {
        $usuario = Usuarios::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuário não encontrado.'], 404);
        }

        $papeis = $usuario->papeis()->pluck('nome'); // Só retorna os nomes dos papéis

        return response()->json([
            'usuario_id' => $usuario->id,
            'nome' => $usuario->nome,
            'email' => $usuario->email,
            'papeis' => $papeis
        ]);
    }
}
