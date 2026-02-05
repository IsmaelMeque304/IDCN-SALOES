<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\Admin\SalaoController as AdminSalaoController;
use App\Http\Controllers\Cliente\SalaoController as ClienteSalaoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ServicoImagemController;
use App\Http\Controllers\SalaoImagemController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\RegistroController;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReservaGrupoController;
use App\Http\Controllers\AgendamentoController;
use App\Http\Controllers\Cliente\DisponibilidadeController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// 🔐 Login e recuperação de senha
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/senha/solicitar-reset', [PasswordResetController::class, 'solicitarReset']);
Route::post('/senha/redefinir', [PasswordResetController::class, 'redefinirSenha']);

// 🔓 Rotas públicas
Route::get('/saloes', [ClienteSalaoController::class, 'index']);
Route::get('/saloes/todos', [ClienteSalaoController::class, 'listarTodos']);
Route::get('/saloes/buscar', [ClienteSalaoController::class, 'buscar']);
Route::get('/saloes/{id}', [ClienteSalaoController::class, 'show']);
Route::get('/servicos', [ServicoController::class, 'index']);
Route::get('/servicos/{id}', [ServicoController::class, 'show']);


// Rotas públicas (não requerem autenticação)
Route::post('/reserva-grupo', [ReservaGrupoController::class, 'store']); // Criar nova reserva em grupo
Route::get('/reserva-grupo/{codigo}', [ReservaGrupoController::class, 'showByCodigo']); // Buscar por código

// 🔓 Rotas públicas para clientes
Route::prefix('cliente')->group(function () {
    Route::get('/saloes', [ClienteSalaoController::class, 'index']);
    Route::get('/saloes/{id}', [ClienteSalaoController::class, 'show']);
    Route::get('/saloes/buscar', [ClienteSalaoController::class, 'buscar']);
});

// 🔐 Rotas protegidas: requer login e papel "admin"
Route::middleware(['auth:api', 'check.papel:admin'])->group(function () {
    // Salões
    Route::post('/saloes', [AdminSalaoController::class, 'store']);
    Route::put('/saloes/{id}', [AdminSalaoController::class, 'update']);
    Route::delete('/saloes/{id}', [AdminSalaoController::class, 'destroy']);
    Route::post('/saloes/{id}/imagens', [SalaoImagemController::class, 'store']);
    Route::get('/saloes/teste/contagem', [AdminSalaoController::class, 'testarSalons']);
    Route::get('/saloes/ativos', [AdminSalaoController::class, 'listarAtivos']);
});

// Serviços
Route::post('/servicos', [ServicoController::class, 'store']);
Route::put('/servicos/{id}', [ServicoController::class, 'update']);
Route::delete('/servicos/{id}', [ServicoController::class, 'destroy']);
Route::post('/servicos/{id}/imagens', [ServicoImagemController::class, 'store']);
Route::get('/servicos/{servico}/fotos', [ServicoController::class, 'fotos']);

// Usuários
Route::post('/usuarios', [UsuariosController::class, 'store']);
Route::get('/usuarios', [UsuariosController::class, 'index']);
Route::put('/usuarios/{id}', [UsuariosController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuariosController::class, 'destroy']);



Route::post('/registrar', [RegistroController::class, 'registrar']);


Route::middleware(['auth:api', 'check.papel:admin'])->group(function () {
    Route::get('/empresa', [EmpresaController::class, 'index']);
    Route::post('/empresa', [EmpresaController::class, 'store']);
    Route::get('/empresa/{id}', [EmpresaController::class, 'show']);
    Route::put('/empresa/{id}', [EmpresaController::class, 'update']);
    Route::delete('/empresa/{id}', [EmpresaController::class, 'destroy']);
});

Route::middleware(['auth:api', 'check.papel:admin'])->group(function () {
    Route::get('/reserva-grupo', [ReservaGrupoController::class, 'index']);
});
// 🔍 Buscar reserva em grupo pelo código (público)
Route::get('/reservas-grupo/codigo/{codigo}', [ReservaGrupoController::class, 'showByCodigo']);


Route::middleware(['auth:api', 'check.papel:admin'])->get('/minha-empresa', [EmpresaController::class, 'minhaEmpresa']);


// Rotas para superadmin validar empresas
Route::middleware(['auth:api', 'check.papel:superadmin'])->group(function () {
    Route::get('/empresas/pendentes', [EmpresaController::class, 'listarPendentes']);
    Route::put('/empresas/{id}/aprovar', [EmpresaController::class, 'aprovar']);
    Route::put('/empresas/{id}/rejeitar', [EmpresaController::class, 'rejeitar']);
});

Route::middleware(['web'])->get('/painel', function (Request $request) {
    $token = $request->query('token');

    if (!$token) return redirect('/login');

    try {
        $usuario = JWTAuth::setToken($token)->authenticate();
        Auth::login($usuario); // ✅ Cria sessão
        return redirect()->route('dashboard');
    } catch (\Exception $e) {
        return redirect('/login')->with('error', 'Token inválido ou expirado.');
    }
});

Route::get('/usuarios/{id}/papeis', [UsuariosController::class, 'listarPapeis']);

// Rotas para agendamentos
Route::post('/agendamentos', [AgendamentoController::class, 'store']);
Route::get('/saloes/{salao}/horarios-disponiveis', [AgendamentoController::class, 'getHorariosDisponiveis']);
Route::get('/saloes/{salao}/servicos', [ServicoController::class, 'getServicosSalao']);
Route::get('/saloes/{salaoId}/horarios-disponiveis', [AgendamentoController::class, 'getHorariosDisponiveis']);
Route::get('/saloes/{id}/horarios-disponiveis', [DisponibilidadeController::class, 'horariosDisponiveis']);
Route::get('/saloes/{id}/dias-disponiveis', [DisponibilidadeController::class, 'diasDisponiveis']);


