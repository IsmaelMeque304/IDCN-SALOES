<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPapel
{
    public function handle(Request $request, Closure $next, ...$papeis)
    {
        /** @var \App\Models\Usuarios $usuario */
        $usuario = auth()->user();

        if (!$usuario) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Usuário não autenticado.'], 401);
            }
            return redirect()->route('login');
        }

        foreach ($papeis as $papel) {
            if ($usuario->temPapel($papel)) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Acesso não autorizado.'], 403);
        }
        return redirect()->route('dashboard')->with('error', 'Acesso não autorizado.');
    }
}
