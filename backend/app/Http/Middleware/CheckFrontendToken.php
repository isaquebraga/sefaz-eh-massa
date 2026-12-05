<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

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
