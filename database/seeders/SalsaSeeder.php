<?php

namespace Database\Seeders;

use App\Models\Salsa;
use Illuminate\Database\Seeder;

class SalsaSeeder extends Seeder
{
    public function run(): void
    {
        $salsas = [
            [
                'nombre'       => 'BBQ Ahumada',
                'descripcion'  => 'Salsa BBQ con un toque de humo natural.',
                'nivel_picante' => 1,
            ],
            [
                'nombre'       => 'Búfalo Clásica',
                'descripcion'  => 'Salsa búfalo tradicional a base de chile y vinagre.',
                'nivel_picante' => 3,
            ],
            [
                'nombre'       => 'Mango Habanero',
                'descripcion'  => 'Mezcla dulce y picante de mango con chile habanero.',
                'nivel_picante' => 4,
            ],
            [
                'nombre'       => 'Chipotle',
                'descripcion'  => 'Salsa ahumada con chile chipotle.',
                'nivel_picante' => 2,
            ],
            [
                'nombre'       => 'Miel Mostaza',
                'descripcion'  => 'Combinación dulce de miel y mostaza dijon.',
                'nivel_picante' => 1,
            ],
            [
                'nombre'       => 'Teriyaki',
                'descripcion'  => 'Salsa japonesa con soya, miel y jengibre.',
                'nivel_picante' => 1,
            ],
            [
                'nombre'       => 'Búfalo Extrema',
                'descripcion'  => 'Versión extremadamente picante de la búfalo clásica.',
                'nivel_picante' => 5,
            ],
            [
                'nombre'       => 'Ranch',
                'descripcion'  => 'Aderezo cremoso de hierbas, perfecto como dip.',
                'nivel_picante' => 1,
            ],
            [
                'nombre'       => 'Sriracha',
                'descripcion'  => 'Salsa tailandesa de chile rojo con ajo.',
                'nivel_picante' => 4,
            ],
            [
                'nombre'       => 'Parmesano Ajo',
                'descripcion'  => 'Salsa cremosa con parmesano y ajo tostado.',
                'nivel_picante' => 1,
            ],
        ];

        foreach ($salsas as $data) {
            Salsa::firstOrCreate(
                ['nombre' => $data['nombre']],
                [
                    'descripcion'   => $data['descripcion'],
                    'nivel_picante' => $data['nivel_picante'],
                    'activa'        => true,
                ]
            );
        }
    }
}
