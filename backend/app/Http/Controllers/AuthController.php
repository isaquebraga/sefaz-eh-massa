<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\DemoSandbox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'senha' => 'required|string',
        ], $this->mensagensValidacao(), [
            'usuario' => 'usuário',
            'senha' => 'senha',
        ]);

        $usuario = Usuario::where('usuario', $request->usuario)->first();

        if (!$usuario || $usuario->is_demo || !Hash::check($request->senha, $usuario->senha)) {
            throw ValidationException::withMessages([
                'usuario' => ['As credenciais estão incorretas.'],
            ]);
        }

        $token = $usuario->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'usuario' => $usuario,
        ]);
    }

    public function loginVisitante(DemoSandbox $sandbox)
    {
        $sandbox->limpar();

        $usuario = $sandbox->usuarioVisitante();
        $token = $usuario->createToken('visitante');

        try {
            $sandbox->criar($token->accessToken->getKey());
        } catch (Throwable $e) {
            $token->accessToken->delete();
            throw $e;
        }

        return response()->json([
            'token' => $token->plainTextToken,
            'usuario' => $usuario,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request, DemoSandbox $sandbox)
    {
        $token = $request->user()->currentAccessToken();

        if ($request->user()->is_demo) {
            $sandbox->remover($token->getKey());
        }

        $token->delete();

        return response()->json(['message' => 'Logout realizado com sucesso.']);
    }
}
