<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROL_ADMIN = 'admin';
    public const ROL_COCINA = 'cocina';
    public const ROL_CLIENTE = 'cliente';

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Un usuario con rol cliente tiene un perfil de cliente
    public function cliente(): HasOne
    {
        return $this->hasOne(Cliente::class);
    }

    public function tieneRol(string $rol): bool
    {
        return $this->rol === $rol;
    }
}
