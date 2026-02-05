<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmpresaAprovada;
use App\Mail\EmpresaRejeitada;
use App\Models\Salao;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'superadmin']);
        $this->shareCommonData();
    }

    private function shareCommonData()
    {
        // Dados para Analytics
        $empresasPendentes = Empresa::where('status', 'pendente')->count();
        $totalUsuarios = Usuarios::count();
        $totalEmpresas = Empresa::count();
        $totalSaloes = Salao::count();

        // 🔧 Adicionando total de administradores
        $totalAdmins = Usuarios::whereHas('papeis', function ($q) {
            $q->where('nome', 'admin');
        })->count();

        // Compartilhar com todas as views
        view()->share([
            'empresasPendentes' => $empresasPendentes,
            'totalUsuarios' => $totalUsuarios,
            'totalEmpresas' => $totalEmpresas,
            'totalSaloes' => $totalSaloes,
            'totalAdmins' => $totalAdmins
        ]);
    }

    public function index()
    {
        // Lista das últimas empresas pendentes
        $empresasPendentesLista = Empresa::where('status', 'pendente')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Últimos 3 usuários cadastrados
        $novosUsuarios = Usuarios::orderBy('data_cadastro', 'desc')
            ->take(5)
            ->get();

        return view('superadmin.dashboard', [
            'empresasPendentesLista' => $empresasPendentesLista,
            'novosUsuarios' => $novosUsuarios
        ]);
    }

    public function aprovarEmpresa($id)
    {
        try {
            $empresa = Empresa::findOrFail($id);
            $empresa->status = 'ativa';
            $empresa->save();

            // Aqui você pode adicionar o envio de email de confirmação
            // Mail::to($empresa->email)->send(new EmpresaAprovada($empresa));

            return response()->json([
                'success' => true,
                'message' => 'Empresa aprovada com sucesso!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao aprovar empresa: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejeitarEmpresa($id, Request $request)
    {
        try {
            $empresa = Empresa::findOrFail($id);
            $empresa->status = 'rejeitada';
            $empresa->motivo_rejeicao = $request->input('motivo');
            $empresa->data_rejeicao = now();
            $empresa->save();

            // Aqui você pode adicionar o envio de email de notificação
            // Mail::to($empresa->email)->send(new EmpresaRejeitada($empresa));

            return response()->json([
                'success' => true,
                'message' => 'Empresa rejeitada com sucesso!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao rejeitar empresa: ' . $e->getMessage()
            ], 500);
        }
    }

    public function detalhesEmpresa($id)
    {
        try {
            // Buscar a empresa com o relacionamento para o usuário que a criou
            $empresa = Empresa::with('administrador')->findOrFail($id);

            return response()->json([
                'id' => $empresa->id,
                'nome' => $empresa->nome,
                'descricao' => $empresa->descricao,
                'status' => $empresa->status,
                'created_at' => $empresa->created_at,
                // Campos do usuário responsável (relacionamento administrador)
                'responsavel_nome' => $empresa->administrador->nome ?? null,
                'responsavel_email' => $empresa->administrador->email ?? null,
                'responsavel_telefone' => $empresa->administrador->telefone ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Empresa não encontrada'], 404);
        }
    }

    public function detalhesUsuario($id)
    {
        try {
            $usuario = Usuarios::findOrFail($id);

            return response()->json([
                'id' => $usuario->id,
                'nome' => $usuario->nome,
                'email' => $usuario->email,
                'telefone' => $usuario->telefone,
                'created_at' => $usuario->data_cadastro,
                'tipo_usuario' => $usuario->papeis()->pluck('nome'),
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Usuário não encontrado'], 404);
        }
    }
}
