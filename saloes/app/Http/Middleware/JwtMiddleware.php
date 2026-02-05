<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Http\Middleware\BaseMiddleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class JwtMiddleware extends BaseMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Verificar se é uma requisição AJAX/API
            $wantsJson = $request->expectsJson() || $request->is('api/*');

            // Tentar pegar o token em ordem de prioridade:
            // 1. Bearer token do cabeçalho
            // 2. Query string 'token'
            // 3. Sessão 'jwt_token'
            // 4. Cookie 'jwt_token'
            $token = $request->bearerToken() 
                    ?? $request->query('token')
                    ?? session('jwt_token')
                    ?? $request->cookie('jwt_token');

            Log::info('JwtMiddleware: Verificando token', [
                'token' => $token ? substr($token, 0, 10) . '...' : 'não encontrado',
                'is_api' => $wantsJson,
                'session_id' => session()->getId()
            ]);

            // Se já estiver autenticado via sessão web, permite o acesso
            if (Auth::guard('web')->check()) {
                return $next($request);
            }

            if (!$token) {
                Log::warning('JwtMiddleware: Token não encontrado');
                return $wantsJson 
                    ? response()->json(['error' => 'Token não encontrado'], 401)
                    : redirect()->route('login')->with('error', 'Sessão expirada. Por favor, faça login novamente.');
            }

            // Definir o token para o JWTAuth
            JWTAuth::setToken($token);
            
            // Tentar autenticar o usuário
            $user = JWTAuth::authenticate();
            
            if (!$user) {
                Log::warning('JwtMiddleware: Usuário não autenticado');
                return $wantsJson 
                    ? response()->json(['error' => 'Usuário não autenticado'], 401)
                    : redirect()->route('login')->with('error', 'Usuário não autenticado.');
            }

            // Criar sessão web para o usuário
            Auth::guard('web')->login($user);
            
            // Salvar o token na sessão para uso futuro
            session(['jwt_token' => $token]);

            return $next($request);
        } catch (Exception $e) {
            Log::error('JwtMiddleware: Erro na autenticação', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return $wantsJson 
                ? response()->json(['error' => 'Token inválido ou expirado'], 401)
                : redirect()->route('login')->with('error', 'Token inválido ou expirado. Por favor, faça login novamente.');
        }
    }
} 