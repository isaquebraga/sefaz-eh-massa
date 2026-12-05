<?php

namespace App\Http\Middleware;

use App\Services\DemoSandbox;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UseDemoSandbox
{
    public const ATRIBUTO = 'demo_sandbox';

    public function __construct(private DemoSandbox $sandbox) {}

    public function handle(Request $request, Closure $next)
    {
        $usuario = $request->user('sanctum');

        if (!$usuario?->is_demo) {
            return $next($request);
        }

        $principal = DB::getDefaultConnection();

        $this->sandbox->ativar($usuario->currentAccessToken()->getKey());
        $request->attributes->set(self::ATRIBUTO, true);

        try {
            return $next($request);
        } finally {
            DB::setDefaultConnection($principal);
            DB::purge(DemoSandbox::CONEXAO);
        }
    }
}
