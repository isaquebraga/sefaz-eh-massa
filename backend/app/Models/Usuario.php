<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $authPasswordName = 'senha';

    protected $rememberTokenName = '';

    protected $fillable = [
        'usuario',
        'senha',
    ];

    protected $hidden = ['senha'];

    protected $casts = [
        'is_admin' => 'boolean',
        'is_demo' => 'boolean',
    ];

    protected $attributes = [
        'is_admin' => false,
        'is_demo' => false,
    ];

    public function scopeReais($query)
    {
        return $query->where('is_demo', false);
    }
}
