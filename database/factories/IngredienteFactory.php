<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class IngredienteFactory extends Factory
{
    public function definition(): array
    {
        $unidades = ['kg', 'g', 'L', 'mL', 'piezas'];

        return [
            'nombre'              => $this->faker->unique()->words(2, true),
            'unidad_medida'       => $this->faker->randomElement($unidades),
            'cantidad_disponible' => $this->faker->randomFloat(3, 1, 50),
            'existencia_minima'   => $this->faker->randomFloat(3, 0.5, 5),
        ];
    }
}
