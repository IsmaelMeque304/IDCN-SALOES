<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Primeiro, tenta autenticar via sessão web
            if (Auth::guard('web')->check()) {
                return $next($request);
            }

            // Se não houver sessão, tenta autenticar via token JWT
            $token = $request->bearerToken() ?? $request->input('token') ?? $request->query('token');
            
            if (!$token) {
                Log::warning('Tentativa de acesso sem token JWT ou sessão');
                return redirect()->route('login')->with('error', 'Não autorizado');
            }

            $user = JWTAuth::parseToken()->authenticate();
            
            if (!$user) {
                Log::warning('Usuário não encontrado para o token JWT');
                return redirect()->route('login')->with('error', 'Usuário não encontrado');
            }

            // Cria sessão web para o usuário
            Auth::guard('web')->login($user);
            
            return $next($request);
        } catch (\Exception $e) {
            Log::error('Erro no middleware JWT: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Token inválido ou expirado');
        }
    }
} 