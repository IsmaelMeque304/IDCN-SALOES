<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            // Limpar TODAS as sessões e tokens
            Auth::logout();
            Session::flush();
            session()->invalidate();
            session()->regenerate();
            
            // Remover qualquer token JWT existente
            try {
                JWTAuth::invalidate(JWTAuth::getToken());
            } catch (\Exception $e) {
                // Ignora erro se não houver token
            }
            
            Log::info('Iniciando processo de login', [
                'email' => $request->email,
                'session_id' => session()->getId()
            ]);

            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            Log::info('Credenciais validadas', ['email' => $credentials['email']]);

            // Tentar autenticar com as credenciais
            if (!$token = Auth::guard('api')->attempt($credentials)) {
                Log::warning('Credenciais inválidas', ['email' => $credentials['email']]);
                return response()->json(['message' => 'Credenciais inválidas'], 401);
            }

            $usuario = Auth::guard('api')->user();
            
            // Criar sessão web
            Auth::guard('web')->login($usuario);
            
            Log::info('Login bem-sucedido', [
                'id' => $usuario->id,
                'email' => $usuario->email,
                'session_id' => session()->getId()
            ]);

            // Retornar o token JWT e redirecionar para o dashboard
            return response()->json([
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
                'redirect_url' => route('dashboard')
            ]);

        } catch (\Exception $e) {
            Log::error('Erro no login: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return response()->json(['message' => 'Erro ao processar login.'], 500);
        }
    }

    public function logout()
    {
        try {
            // Limpar todas as sessões e tokens
            Auth::logout();
            Session::flush();
            session()->invalidate();
            session()->regenerate();
            
            // Remover qualquer token JWT existente
            try {
                $token = JWTAuth::getToken();
                if ($token) {
                    JWTAuth::invalidate($token);
                }
            } catch (\Exception $e) {
                // Ignora erro se não houver token
            }
            
            // Limpar tokens do localStorage/sessionStorage
            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Logout realizado com sucesso',
                    'redirect_url' => route('login')
                ]);
            }

            return redirect()->route('login');
        } catch (\Exception $e) {
            Log::error('Erro no logout: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json(['message' => 'Erro ao realizar logout'], 500);
            }
            
            return redirect()->route('login')->with('error', 'Erro ao realizar logout');
        }
    }
}
