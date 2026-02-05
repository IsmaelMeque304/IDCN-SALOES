<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empresa;
use App\Models\Usuarios;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        /** @var Usuarios $usuario */
        $usuario = Auth::user();

        Log::info('Dashboard: Carregando para usuário', [
            'user_id' => $usuario->id,
            'email' => $usuario->email,
            'session_id' => session()->getId()
        ]);

        // Verificar papel de superadmin
        if (method_exists($usuario, 'temPapel') && $usuario->temPapel('superadmin')) {
            Log::info('Redirecionando usuário superadmin', [
                'user_id' => $usuario->id,
                'email' => $usuario->email
            ]);
            return redirect()->route('superadmin.dashboard');
        }

        // Buscar empresa do usuário
        $empresa = Empresa::where('usuarios_id', $usuario->id)->first();

        Log::info('Empresa encontrada para o usuário', [
            'user_id' => $usuario->id,
            'email' => $usuario->email,
            'empresa_id' => $empresa ? $empresa->id : null,
            'empresa_status' => $empresa ? $empresa->status : 'sem empresa'
        ]);

        if (!$empresa) {
            return view('admin.dashboard', [
                'mensagem' => 'Empresa não encontrada',
                'totalSaloes' => 0,
                'empresa_status' => 'pendente',
                'totalServicos' => 0,
                'reservasPendentes' => 0,
                'reservasConfirmadas' => 0,
                'reservasCanceladas' => 0,
                'ultimasReservas' => collect(),
                'saloesNomes' => [],
                'reservasPorSalao' => [],
                'totalReservas' => 0
            ]);
        }

        // Buscar reservas recentes do admin (por empresa)
        $ultimasReservas = \App\Models\Reserva::whereHas('salao', function($query) use ($empresa) {
                $query->where('empresa_id', $empresa->id);
            })
            ->with(['cliente', 'salao'])
            ->latest()
            ->take(5)
            ->get();

        // Outras métricas
        $totalSaloes = \App\Models\Salao::where('empresa_id', $empresa->id)->count();
        $totalServicos = \App\Models\Servico::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->count();
        $reservasPendentes = \App\Models\Reserva::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'pendente')->count();
        $reservasConfirmadas = \App\Models\Reserva::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'confirmada')->count();
        $reservasCanceladas = \App\Models\Reserva::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'cancelada')->count();
        $saloesNomes = \App\Models\Salao::where('empresa_id', $empresa->id)->pluck('nome')->toArray();
        $reservasPorSalao = [];
        foreach ($saloesNomes as $nome) {
            $reservasPorSalao[] = 0; // ou calcule conforme sua lógica
        }
        $totalReservas = \App\Models\Reserva::whereHas('salao', function($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->count();

        return view('admin.dashboard', [
            'usuario' => $usuario,
            'empresa' => $empresa,
            'empresa_status' => $empresa ? $empresa->status : 'pendente',
            'ultimasReservas' => $ultimasReservas,
            'totalSaloes' => $totalSaloes,
            'totalServicos' => $totalServicos,
            'reservasPendentes' => $reservasPendentes,
            'reservasConfirmadas' => $reservasConfirmadas,
            'reservasCanceladas' => $reservasCanceladas,
            'saloesNomes' => $saloesNomes,
            'reservasPorSalao' => $reservasPorSalao,
            'totalReservas' => $totalReservas
        ]);
    }
}
