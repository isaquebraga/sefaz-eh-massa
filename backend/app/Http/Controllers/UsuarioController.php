<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private const ATRIBUTOS = [
        'usuario' => 'usuário',
        'senha' => 'senha',
    ];

    public function index()
    {
        return response()->json(Usuario::orderBy('usuario')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'usuario' => ['required', 'string', 'max:255', 'regex:/^\S+$/', Rule::unique('usuarios', 'usuario')],
            'senha' => 'required|string|min:8',
        ], $this->mensagens(), self::ATRIBUTOS);

        // Usuários criados pelo painel são sempre internos (não administradores).
        $usuario = Usuario::create([
            'usuario' => $validated['usuario'],
            'senha' => Hash::make($validated['senha']),
        ]);

        return response()->json($usuario, 201);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->is_admin) {
            return response()->json(['message' => 'O usuário administrador não pode ser editado pelo painel.'], 403);
        }

        $validated = $request->validate([
            'usuario' => ['required', 'string', 'max:255', 'regex:/^\S+$/', Rule::unique('usuarios', 'usuario')->ignore($usuario->id)],
            'senha' => 'nullable|string|min:8',
        ], $this->mensagens(), self::ATRIBUTOS);

        $usuario->usuario = $validated['usuario'];

        if (!empty($validated['senha'])) {
            $usuario->senha = Hash::make($validated['senha']);
            // Troca de senha encerra as sessões ativas do usuário.
            $usuario->tokens()->delete();
        }

        $usuario->save();

        return response()->json($usuario);
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);

        if ($usuario->is_admin) {
            return response()->json(['message' => 'O usuário administrador não pode ser excluído.'], 403);
        }

        $usuario->tokens()->delete();
        $usuario->delete();

        return response()->json(['message' => 'Usuário excluído com sucesso.']);
    }

    private function mensagens(): array
    {
        return [
            ...$this->mensagensValidacao(),
            'usuario.regex' => 'O usuário não pode conter espaços.',
        ];
    }
}
