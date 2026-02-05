<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use App\Models\Avaliacao;
use App\Models\Salao;
use App\Models\Servico;
use App\Models\Reserva;
use App\Models\Notificacao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
    
        // Buscar empresa do usuário
        $empresa = Empresa::where('usuarios_id', $admin->id)->first();
    
        Log::info('AdminDashboard - Status da empresa', [
            'user_id' => $admin->id,
            'empresa_id' => $empresa ? $empresa->id : null,
            'empresa_status' => $empresa ? $empresa->status : 'pendente'
        ]);
    
        // Total de salões
        $totalSaloes = Salao::where('admin_id', $admin->id)->count();
    
        // Total de serviços
        $totalServicos = Servico::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->count();
    
        // Avaliação média
        $avaliacaoMedia = Avaliacao::whereHas('reserva.salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->avg('nota');
    
        // Reservas
        $reservasPendentes = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->where('status', 'pendente')->count();
    
        $reservasConfirmadas = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->where('status', 'confirmada')->count();
    
        $reservasCanceladas = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->where('status', 'cancelada')->count();
    
        // Últimas reservas
        $ultimasReservas = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->with(['cliente', 'salao'])
          ->latest()
          ->take(5)
          ->get();
    
        // Notificações recentes
        $notificacoesRecentes = Notificacao::where('admin_id', $admin->id)
            ->latest()
            ->take(5)
            ->get();
    
        // Gráfico de reservas por salão (últimos 7 dias)
        $saloes = Salao::where('admin_id', $admin->id)->get();
        $saloesNomes = [];
        $reservasPorSalao = [];
    
        foreach ($saloes as $salao) {
            $saloesNomes[] = $salao->nome;
            $reservasPorSalao[] = Reserva::where('salao_id', $salao->id)
                ->where('data_reserva', '>=', Carbon::now()->subDays(7))
                ->count();
        }
    
        // Total de reservas
        $totalReservas = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })->count();

        $empresa_status = $empresa->status;

    
        return view('admin.dashboard', compact(
            'empresa',
            'empresa_status',
            'totalSaloes',
            'totalServicos',
            'avaliacaoMedia',
            'reservasPendentes',
            'reservasConfirmadas',
            'reservasCanceladas',
            'ultimasReservas',
            'notificacoesRecentes',
            'saloesNomes',
            'reservasPorSalao',
            'totalReservas'
        ));
    }
    
    public function detalhesReserva($id)
    {
        try {
            $reserva = Reserva::with(['cliente', 'salao', 'servicos'])
                ->whereHas('salao', function($query) {
                    $query->where('admin_id', Auth::id());
                })
                ->findOrFail($id);

            return response()->json([
                'cliente_nome' => $reserva->cliente->nome,
                'salao_nome' => $reserva->salao->nome,
                'data_formatada' => Carbon::parse($reserva->data_reserva)->format('d/m/Y H:i'),
                'status' => $reserva->status,
                'servicos' => $reserva->servicos->map(function($servico) {
                    return [
                        'nome' => $servico->nome,
                        'preco' => number_format($servico->preco, 2, ',', '.')
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Reserva não encontrada'], 404);
        }
    }

    public function listarReservas()
    {
        $admin = Auth::user();
        
        $reservas = Reserva::whereHas('salao', function($query) use ($admin) {
            $query->where('admin_id', $admin->id);
        })
        ->with(['cliente', 'salao', 'servicos'])
        ->latest()
        ->paginate(6);

        return view('admin.reservas.index', compact('reservas'));
    }
} 