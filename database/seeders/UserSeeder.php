<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = [
            [
                'name'     => 'Administrador',
                'email'    => 'admin@wingcontrol.com',
                'password' => Hash::make('admin1234'),
                'rol'      => 'admin',
                'activo'   => true,
            ],
            [
                'name'     => 'Carlos Mesero',
                'email'    => 'mesero@wingcontrol.com',
                'password' => Hash::make('mesero1234'),
                'rol'      => 'mesero',
                'activo'   => true,
            ],
            [
                'name'     => 'Ana Cocina',
                'email'    => 'cocina@wingcontrol.com',
                'password' => Hash::make('cocina1234'),
                'rol'      => 'cocina',
                'activo'   => true,
            ],
        ];

        foreach ($usuarios as $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
