<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MesaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'numero'    => $this->faker->unique()->numberBetween(1, 99),
            'capacidad' => $this->faker->randomElement([2, 4, 6, 8]),
            'estado'    => 'disponible',
        ];
    }
}
