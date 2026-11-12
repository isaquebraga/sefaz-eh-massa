<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Imposto extends Model
{
    use HasFactory;

    /** Ícones aceitos (precisam existir no frontend: ImpostosView.vue e components/Impostos.vue). */
    public const ICONES = ['predio', 'maleta', 'casa', 'carrinho', 'dolar', 'fabrica'];

    protected $table = 'impostos';

    protected $fillable = [
        'sigla',
        'nome_completo',
        'icone',
        'descricao',
        'finalidade',
        'curiosidades',
    ];

    protected $casts = [
        'curiosidades' => 'array',
    ];

    protected $attributes = [
        'curiosidades' => '[]',
    ];
}
