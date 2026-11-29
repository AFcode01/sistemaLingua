<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // Verificar se o utilizador está autenticado
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Verificar se possui o perfil necessário
        if (!in_array(auth()->user()->role, $roles)) {
            abort(403, 'Não tens permissão para aceder a esta página.');
        }

        return $next($request);
    }
}
