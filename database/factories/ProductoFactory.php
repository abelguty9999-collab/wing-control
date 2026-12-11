<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $productos = [
            ['nombre' => 'Alitas BBQ (6 pzas)',         'categoria' => 'Alitas',       'precio' => 95.00],
            ['nombre' => 'Alitas Búfalo (6 pzas)',      'categoria' => 'Alitas',       'precio' => 95.00],
            ['nombre' => 'Alitas Mango Habanero (6)',   'categoria' => 'Alitas',       'precio' => 100.00],
            ['nombre' => 'Boneless BBQ (10 pzas)',      'categoria' => 'Boneless',     'precio' => 90.00],
            ['nombre' => 'Boneless Chipotle (10 pzas)', 'categoria' => 'Boneless',     'precio' => 90.00],
            ['nombre' => 'Hamburguesa Clásica',         'categoria' => 'Hamburguesas', 'precio' => 85.00],
            ['nombre' => 'Hamburguesa Doble Cheddar',   'categoria' => 'Hamburguesas', 'precio' => 110.00],
            ['nombre' => 'Papas Fritas',                'categoria' => 'Complementos', 'precio' => 40.00],
            ['nombre' => 'Aros de Cebolla',             'categoria' => 'Complementos', 'precio' => 45.00],
            ['nombre' => 'Refresco',                    'categoria' => 'Bebidas',      'precio' => 30.00],
            ['nombre' => 'Agua Natural',                'categoria' => 'Bebidas',      'precio' => 20.00],
            ['nombre' => 'Limonada',                    'categoria' => 'Bebidas',      'precio' => 35.00],
        ];

        $item = $this->faker->randomElement($productos);

        $categoriaId = Categoria::where('nombre', $item['categoria'])->value('id')
            ?? Categoria::first()?->id
            ?? 1;

        return [
            'categoria_id' => $categoriaId,
            'nombre'       => $item['nombre'],
            'descripcion'  => $this->faker->sentence(),
            'precio'       => $item['precio'],
            'disponible'   => true,
        ];
    }
}
