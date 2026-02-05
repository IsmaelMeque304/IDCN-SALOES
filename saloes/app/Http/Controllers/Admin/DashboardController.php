<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use App\Models\Empresa;
use App\Models\Salao;
use App\Models\Servico;
use App\Models\Reserva;
use App\Models\ReservaGrupo;
use App\Models\Notificacao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user();

        // Buscar a empresa do admin
        $empresa = Empresa::where('usuarios_id', $admin->id)->first();

        Log::info('AdminDashboard - Status da empresa', [
            'user_id' => $admin->id,
            'empresa_id' => $empresa ? $empresa->id : null,
            'empresa_status' => $empresa ? $empresa->status : 'pendente'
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

        // Total de salões
        $totalSaloes = Salao::where('empresa_id', $empresa->id)->count();

        // Total de serviços
        $totalServicos = Servico::whereHas('salao', function ($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->count();

        // // Avaliação média
        // $avaliacaoMedia = Avaliacao::whereHas('reserva.salao', function ($query) use ($empresa) {
        //     $query->where('empresa_id', $empresa->id);
        // })->avg('nota');

        // Reservas
        $reservasPendentes = Reserva::whereHas('salao', function ($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'pendente')->count();

        $reservasConfirmadas = Reserva::whereHas('salao', function ($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'confirmada')->count();

        $reservasCanceladas = Reserva::whereHas('salao', function ($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->where('status', 'cancelada')->count();

        // Últimas reservas
        // $ultimasReservas = Reserva::whereHas('salao', function ($query) use ($empresa) {
        //     $query->where('empresa_id', $empresa->id);
        // })->with(['grupo', 'salao'])
        //     ->latest()
        //     ->take(5)
        //     ->get();


        $ultimasReservas = ReservaGrupo::with(['reservas.salao', 'reservas.cliente'])
            ->get()
            ->flatMap(function ($grupo) use ($empresa) {
                return $grupo->reservas->filter(function ($reserva) use ($empresa) {
                    return $reserva->salao && $reserva->salao->empresa_id == $empresa->id;
                });
            })
            ->sortByDesc('created_at')
            ->take(7)
            ->values(); // garantir que seja uma Collection contínua


        $grupos = ReservaGrupo::with(['reservas.salao'])->get();

        foreach ($grupos as $g) {
            Log::info('Grupo:', ['grupo_id' => $g->id, 'nome' => $g->nome]);

            foreach ($g->reservas as $r) {
                Log::info('Reserva do grupo', [
                    'reserva_id' => $r->id,
                    'salao_id' => $r->saloes_id,
                    'salao_empresa_id' => optional($r->salao)->empresa_id,
                ]);
            }
        }



        // // Notificações recentes
        // $notificacoesRecentes = Notificacao::where('admin_id', $admin->id)
        //     ->latest()
        //     ->take(5)
        //     ->get();

        // Gráfico de reservas por salão (últimos 7 dias)
        $saloes = Salao::where('empresa_id', $empresa->id)->get();
        $saloesNomes = [];
        $reservasPorSalao = [];

        foreach ($saloes as $salao) {
            $saloesNomes[] = $salao->nome;
            $reservasPorSalao[] = Reserva::where('saloes_id', $salao->id)
                ->where('data_hora', '>=', Carbon::now()->subDays(7))
                ->count();
        }

        // Total de reservas
        $totalReservas = Reserva::whereHas('salao', function ($query) use ($empresa) {
            $query->where('empresa_id', $empresa->id);
        })->count();

        $empresa_status = $empresa->status;


        return view('admin.dashboard', compact(
            'totalSaloes',
            'empresa_status',
            'totalServicos',
            // 'avaliacaoMedia',
            'reservasPendentes',
            'reservasConfirmadas',
            'reservasCanceladas',
            'ultimasReservas',
            // 'notificacoesRecentes',
            'saloesNomes',
            'reservasPorSalao',
            'totalReservas'
        ));
    }
}
