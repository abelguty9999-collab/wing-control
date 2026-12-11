<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SalsaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre'        => $this->faker->unique()->words(2, true),
            'descripcion'   => $this->faker->sentence(),
            'nivel_picante' => $this->faker->numberBetween(1, 5),
            'activa'        => true,
        ];
    }
}
