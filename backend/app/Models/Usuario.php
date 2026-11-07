<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory;

    /** Coluna de senha usada pelo Authenticatable. */
    protected $authPasswordName = 'senha';

    /** Esta tabela não possui coluna remember_token. */
    protected $rememberTokenName = '';

    protected $fillable = [
        'usuario',
        'senha',
    ];

    protected $hidden = ['senha'];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    protected $attributes = [
        'is_admin' => false,
    ];
}
