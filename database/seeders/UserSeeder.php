<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Administrador Chuys', 'email' => 'admin@chuys.com', 'rol' => User::ROL_ADMIN],
            ['name' => 'Cocina Plancha', 'email' => 'cocina@chuys.com', 'rol' => User::ROL_COCINA],
            ['name' => 'Cliente Demo', 'email' => 'cliente@chuys.com', 'rol' => User::ROL_CLIENTE],
        ];

        foreach ($usuarios as $datos) {
            // Si el correo ya existe lo actualiza; si no, lo crea (se puede correr varias veces)
            $user = User::updateOrCreate(
                ['email' => $datos['email']],
                [
                    'name' => $datos['name'],
                    'password' => 'Chuys2026!',
                    'rol' => $datos['rol'],
                ]
            );

            if ($datos['rol'] === User::ROL_CLIENTE) {
                Cliente::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'telefono' => '8710000000',
                        'direccion' => 'Col. Los Viñedos, Torreón',
                        'puntos' => 0,
                    ]
                );
            }
        }
    }
}
