<?php

namespace App\Http\Controllers;

use App\Models\Imposto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ImpostoController extends Controller
{
    public function index()
    {
        return response()->json(Imposto::orderBy('sigla')->get());
    }

    public function store(Request $request)
    {
        $imposto = Imposto::create($this->validar($request));

        return response()->json($imposto, 201);
    }

    public function update(Request $request, $id)
    {
        $imposto = Imposto::findOrFail($id);

        $imposto->update($this->validar($request, $imposto->id));

        return response()->json($imposto);
    }

    public function destroy($id)
    {
        $imposto = Imposto::findOrFail($id);
        $imposto->delete();

        return response()->json(['message' => 'Imposto excluído com sucesso.']);
    }

    private function validar(Request $request, ?int $ignorarId = null): array
    {
        $validated = $request->validate([
            'sigla' => ['required', 'string', 'max:10', Rule::unique('impostos', 'sigla')->ignore($ignorarId)],
            'nome_completo' => 'required|string|max:255',
            'icone' => ['required', 'string', Rule::in(Imposto::ICONES)],
            'descricao' => 'required|string',
            'finalidade' => 'required|string',
            'curiosidades' => 'nullable|array',
            'curiosidades.*' => 'nullable|string|max:500',
        ], $this->mensagensValidacao(), [
            'sigla' => 'sigla',
            'nome_completo' => 'nome completo',
            'icone' => 'ícone',
            'descricao' => 'descrição',
            'finalidade' => 'finalidade',
            'curiosidades' => 'curiosidades',
            'curiosidades.*' => 'curiosidade',
        ]);

        // Remove itens vazios (o Laravel converte strings vazias em null).
        $validated['curiosidades'] = array_values(array_filter(
            array_map(fn ($c) => trim((string) $c), $validated['curiosidades'] ?? []),
            fn ($c) => $c !== ''
        ));

        return $validated;
    }
}
