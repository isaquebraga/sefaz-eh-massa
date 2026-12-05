<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $usuario = $request->user();
        $emSandbox = $request->attributes->get(UseDemoSandbox::ATRIBUTO) === true;

        if ($usuario?->is_demo && !$emSandbox) {
            return response()->json(['message' => 'Ambiente de demonstração indisponível.'], 403);
        }

        if (!$usuario?->is_admin && !$emSandbox) {
            return response()->json(['message' => 'Apenas administradores podem realizar esta ação.'], 403);
        }

        return $next($request);
    }
}
