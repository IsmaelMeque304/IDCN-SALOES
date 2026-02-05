<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class ConvertTokenToSession
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->has('token')) {
            try {
                $token = $request->query('token');
                $user = JWTAuth::setToken($token)->authenticate();
                
                if ($user) {
                    Auth::login($user);
                    return redirect('/dashboard');
                }
            } catch (\Exception $e) {
                return redirect('/login')->with('error', 'Token inválido ou expirado');
            }
        }

        return $next($request);
    }
} 