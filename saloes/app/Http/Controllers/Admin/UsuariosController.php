<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\PapelService;

class UsuariosController extends Controller
{
    public function index()
    {
        $usuarios = Usuarios::with('papeis')->get();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request)
    {
        (new PapelService())->ensureDefaultPapeis(['cliente', 'admin', 'superadmin']);

        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|string|min:6',
            'telefone' => 'required|string|max:20',
            'tipo_usuario' => 'required|in:admin,superadmin'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $usuario = Usuarios::create($validated);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuário criado com sucesso!');
    }

    public function edit(Usuarios $usuario)
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuarios $usuario)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $usuario->id,
            'telefone' => 'required|string|max:20',
            'tipo_usuario' => 'required|in:admin,superadmin'
        ]);

        $usuario->update($validated);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy(Usuarios $usuario)
    {
        $usuario->delete();
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuário excluído com sucesso!');
    }
} 
