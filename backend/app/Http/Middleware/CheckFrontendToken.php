<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Filtro simples para que a API só responda a requisições vindas do frontend.
 * Não é um mecanismo de segurança: o token fica visível no bundle do frontend.
 * A proteção real das rotas de escrita é feita pelo auth:sanctum.
 */
class CheckFrontendToken
{
    public function handle(Request $request, Closure $next)
    {
        $validToken = config('app.frontend_secret');
        $token = $request->header('X-Frontend-Token');

        if (!is_string($token) || !hash_equals((string) $validToken, $token)) {
            return response()->json(['message' => 'Acesso não autorizado.'], 403);
        }

        return $next($request);
    }
}
