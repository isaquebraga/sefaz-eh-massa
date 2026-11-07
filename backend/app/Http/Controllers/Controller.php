<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Mensagens de validação em português, compartilhadas entre os controllers.
     */
    protected function mensagensValidacao(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser um texto.',
            'array' => 'O campo :attribute deve ser uma lista.',
            'max' => 'O campo :attribute não pode ter mais que :max caracteres.',
            'min' => 'O campo :attribute deve ter no mínimo :min caracteres.',
            'unique' => 'Este valor de :attribute já está em uso.',
            'in' => 'O valor selecionado para :attribute é inválido.',
            'regex' => 'O campo :attribute está em um formato inválido.',
        ];
    }
}
