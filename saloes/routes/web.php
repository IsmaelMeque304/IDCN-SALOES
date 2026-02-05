<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SalaoController;
use App\Http\Controllers\Admin\UsuariosController;
use App\Http\Controllers\Admin\ServicoController;
use App\Http\Controllers\EstatisticasController;
use App\Http\Controllers\Cliente\SalaoController as ClienteSalaoController;
use App\Mail\ReservaConfirmada;
use Illuminate\Support\Facades\Mail;


// Rotas públicas
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

//Rotas de teste
Route::get('/limpar-cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    return 'Cache limpo!';
});


// Rotas de Autenticação
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/api/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.web');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/cadastro', function () {
    return view('auth.cadastro');
})->name('auth.cadastro');

// Rotas protegidas
Route::middleware(['web', 'auth'])->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
    // Rotas de Salões
    Route::get('/dashboard/saloes', function () {
        return view('dashboard.saloes');
    })->name('saloes');
    
    // Rotas de Serviços
    Route::get('/dashboard/servicos', function () {
        return view('dashboard.servico');
    })->name('servicos');
});

// Rotas do Superadmin
Route::middleware(['auth', 'check.papel:superadmin'])->prefix('superadmin')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'index'])->name('superadmin.dashboard');
    Route::post('/empresa/{id}/aprovar', [SuperAdminController::class, 'aprovarEmpresa'])->name('superadmin.empresa.aprovar');
    Route::post('/empresa/{id}/rejeitar', [SuperAdminController::class, 'rejeitarEmpresa'])->name('superadmin.empresa.rejeitar');
    Route::get('/empresa/{id}/detalhes', [SuperAdminController::class, 'detalhesEmpresa'])->name('superadmin.empresa.detalhes');
    Route::get('/usuario/{id}/detalhes', [SuperAdminController::class, 'detalhesUsuario'])->name('superadmin.usuario.detalhes');
});

// Rotas do Admin
Route::middleware(['auth', 'check.papel:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/reservas', [AdminDashboardController::class, 'listarReservas'])->name('admin.reservas.index');
    Route::get('/reservas/{id}/detalhes', [AdminDashboardController::class, 'detalhesReserva'])->name('admin.reservas.detalhes');
    
    // Rotas de Gestão de Salões
    Route::resource('saloes', SalaoController::class)->parameters([
        'saloes' => 'salao'
    ])->names([
        'index' => 'admin.saloes.index',
        'create' => 'admin.saloes.create',
        'store' => 'admin.saloes.store',
        'edit' => 'admin.saloes.edit',
        'update' => 'admin.saloes.update',
        'destroy' => 'admin.saloes.destroy',
    ]);

    Route::get('/saloes/{salao}/view', [SalaoController::class, 'show'])->name('admin.saloes.view');

    // Rotas de Gestão de Serviços
    Route::resource('servicos', ServicoController::class)->parameters([
        'servicos' => 'servico'
    ])->names([
        'index' => 'admin.servicos.index',
        'create' => 'admin.servicos.create',
        'store' => 'admin.servicos.store',
        'show' => 'admin.servicos.show',
        'edit' => 'admin.servicos.edit',
        'update' => 'admin.servicos.update',
        'destroy' => 'admin.servicos.destroy',
    ]);

    // Rotas de Gestão de Usuários
    Route::resource('usuarios', UsuariosController::class)->names([
        'index' => 'admin.usuarios.index',
        'create' => 'admin.usuarios.create',
        'store' => 'admin.usuarios.store',
        'edit' => 'admin.usuarios.edit',
        'update' => 'admin.usuarios.update',
        'destroy' => 'admin.usuarios.destroy',
    ]);
});

// Rota para a página de estatísticas
Route::get('/estatisticas', function () {
    return view('estatisticas.index');
})->name('estatisticas.index');

// Rotas de salões
Route::get('/saloes', [ClienteSalaoController::class, 'index'])->name('saloes.index');
Route::get('/saloes/{id}', [ClienteSalaoController::class, 'detalhes'])->name('saloes.detalhes');
Route::get('/saloes/buscar', [ClienteSalaoController::class, 'buscar'])->name('saloes.buscar');
Route::get('/saloes/{id}/servicos', [App\Http\Controllers\Cliente\SalaoController::class, 'servicos'])->name('saloes.servicos');
Route::get('/saloes/{id}/horarios', [App\Http\Controllers\Cliente\SalaoController::class, 'horarios'])->name('saloes.horarios');


Route::get('/teste-email', function () {
    $dados = [
        'nome' => 'Ismael Meque',
        'data' => '2025-06-10',
        'hora' => '14:30',
        'salao' => 'Salão de Beleza Central',
        'codigo' => 'IDCI-ABC123',
    ];

    Mail::to('teste@exemplo.com')->send(new ReservaConfirmada(
        $dados['nome'],
        $dados['data'],
        $dados['hora'],
        $dados['salao'],
        $dados['codigo']
    ));

    return 'E-mail de teste enviado com sucesso!';
});

Route::post('/api/enviar-email-confirmacao', function (Request $request) {
    $dados = $request->validate([
        'nome' => 'required|string',
        'data' => 'required|date',
        'hora' => 'required|string',
        'salao' => 'required|string',
        'codigo' => 'required|string',
        'email' => 'required|email'
    ]);

    Mail::to($dados['email'])->send(new ReservaConfirmada(
        $dados['nome'],
        $dados['data'],
        $dados['hora'],
        $dados['salao'],
        $dados['codigo']
    ));

    return response()->json(['success' => true]);
});
