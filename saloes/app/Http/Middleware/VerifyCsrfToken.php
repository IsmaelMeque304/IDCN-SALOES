<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Log;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*',
        'painel'
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        if ($this->isReading($request) || 
            $this->runningUnitTests() || 
            $this->inExceptArray($request) ||
            $this->tokensMatch($request)) {
            return $next($request);
        }

        Log::warning('CSRF token mismatch', [
            'url' => $request->url(),
            'method' => $request->method(),
            'token' => $request->input('_token'),
            'session_token' => session('_token')
        ]);

        return redirect()->back()->with('error', 'Token CSRF inválido. Por favor, tente novamente.');
    }
}
