<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            [
                'nombre' => 'Alitas',
                'descripcion' => 'Alitas de pollo con diferentes salsas.',
            ],
            [
                'nombre' => 'Boneless',
                'descripcion' => 'Trozos de pollo empanizados sin hueso.',
            ],
            [
                'nombre' => 'Hamburguesas',
                'descripcion' => 'Hamburguesas de diferentes especialidades.',
            ],
            [
                'nombre' => 'Bebidas',
                'descripcion' => 'Refrescos y bebidas preparadas.',
            ],
            [
                'nombre' => 'Complementos',
                'descripcion' => 'Papas, aros de cebolla y otros acompañamientos.',
            ],
            [
                'nombre' => 'Salsas',
                'descripcion' => 'Variedad de salsas y aderezos.',
            ],
            [
                'nombre' => 'Postres',
                'descripcion' => 'Postres disponibles en el restaurante.',
            ],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['nombre' => $categoria['nombre']],
                [
                    'descripcion' => $categoria['descripcion'],
                    'estado' => true,
                ]
            );
        }
    }
}