<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // Alitas
            [
                'categoria' => 'Alitas',
                'nombre'    => 'Alitas BBQ (6 pzas)',
                'descripcion' => 'Alitas de pollo bañadas en salsa BBQ ahumada.',
                'precio'    => 95.00,
            ],
            [
                'categoria' => 'Alitas',
                'nombre'    => 'Alitas Búfalo (6 pzas)',
                'descripcion' => 'Alitas de pollo con salsa búfalo picante.',
                'precio'    => 95.00,
            ],
            [
                'categoria' => 'Alitas',
                'nombre'    => 'Alitas Mango Habanero (6 pzas)',
                'descripcion' => 'Alitas de pollo con salsa de mango y chile habanero.',
                'precio'    => 100.00,
            ],
            [
                'categoria' => 'Alitas',
                'nombre'    => 'Orden Grande de Alitas (12 pzas)',
                'descripcion' => 'Doce alitas de pollo con la salsa de tu elección.',
                'precio'    => 180.00,
            ],
            // Boneless
            [
                'categoria' => 'Boneless',
                'nombre'    => 'Boneless BBQ (10 pzas)',
                'descripcion' => 'Trozos de pollo empanizados sin hueso con salsa BBQ.',
                'precio'    => 90.00,
            ],
            [
                'categoria' => 'Boneless',
                'nombre'    => 'Boneless Chipotle (10 pzas)',
                'descripcion' => 'Boneless con aderezo de chipotle ahumado.',
                'precio'    => 90.00,
            ],
            [
                'categoria' => 'Boneless',
                'nombre'    => 'Boneless Miel Mostaza (10 pzas)',
                'descripcion' => 'Boneless bañados en salsa de miel y mostaza.',
                'precio'    => 95.00,
            ],
            // Hamburguesas
            [
                'categoria' => 'Hamburguesas',
                'nombre'    => 'Hamburguesa Clásica',
                'descripcion' => 'Pan brioche, carne de res, lechuga, tomate y queso cheddar.',
                'precio'    => 85.00,
            ],
            [
                'categoria' => 'Hamburguesas',
                'nombre'    => 'Hamburguesa Doble Cheddar',
                'descripcion' => 'Doble carne con doble queso cheddar fundido.',
                'precio'    => 110.00,
            ],
            [
                'categoria' => 'Hamburguesas',
                'nombre'    => 'Hamburguesa Wing Especial',
                'descripcion' => 'Hamburguesa con alita frita y jalapeños encurtidos.',
                'precio'    => 120.00,
            ],
            // Complementos
            [
                'categoria' => 'Complementos',
                'nombre'    => 'Papas Fritas',
                'descripcion' => 'Papas fritas crujientes con sal.',
                'precio'    => 40.00,
            ],
            [
                'categoria' => 'Complementos',
                'nombre'    => 'Papas con Queso',
                'descripcion' => 'Papas fritas cubiertas con queso fundido.',
                'precio'    => 55.00,
            ],
            [
                'categoria' => 'Complementos',
                'nombre'    => 'Aros de Cebolla',
                'descripcion' => 'Aros de cebolla empanizados y fritos.',
                'precio'    => 45.00,
            ],
            // Bebidas
            [
                'categoria' => 'Bebidas',
                'nombre'    => 'Refresco',
                'descripcion' => 'Refresco de lata (Coca-Cola, Sprite, Fanta).',
                'precio'    => 30.00,
            ],
            [
                'categoria' => 'Bebidas',
                'nombre'    => 'Agua Natural',
                'descripcion' => 'Botella de agua natural 600 ml.',
                'precio'    => 20.00,
            ],
            [
                'categoria' => 'Bebidas',
                'nombre'    => 'Limonada Natural',
                'descripcion' => 'Limonada fresca preparada al momento.',
                'precio'    => 35.00,
            ],
            [
                'categoria' => 'Bebidas',
                'nombre'    => 'Agua de Jamaica',
                'descripcion' => 'Agua fresca de jamaica preparada en casa.',
                'precio'    => 30.00,
            ],
        ];

        foreach ($productos as $item) {
            $categoriaId = Categoria::where('nombre', $item['categoria'])->value('id');

            if (!$categoriaId) {
                continue; // La categoría no existe, se omite
            }

            Producto::firstOrCreate(
                [
                    'nombre'       => $item['nombre'],
                    'categoria_id' => $categoriaId,
                ],
                [
                    'descripcion' => $item['descripcion'],
                    'precio'      => $item['precio'],
                    'disponible'  => true,
                ]
            );
        }
    }
}
