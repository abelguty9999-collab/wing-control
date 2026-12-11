<?php

namespace Database\Seeders;

use App\Models\Ingrediente;
use Illuminate\Database\Seeder;

class IngredienteSeeder extends Seeder
{
    public function run(): void
    {
        $ingredientes = [
            // Carnes
            ['nombre' => 'Alitas de pollo',      'unidad_medida' => 'kg',     'cantidad_disponible' => 15.000, 'existencia_minima' => 3.000],
            ['nombre' => 'Pechuga de pollo',      'unidad_medida' => 'kg',     'cantidad_disponible' => 10.000, 'existencia_minima' => 2.000],
            ['nombre' => 'Carne de res molida',   'unidad_medida' => 'kg',     'cantidad_disponible' => 8.000,  'existencia_minima' => 2.000],
            // Empanizados y fritos
            ['nombre' => 'Pan molido',            'unidad_medida' => 'kg',     'cantidad_disponible' => 5.000,  'existencia_minima' => 1.000],
            ['nombre' => 'Aceite vegetal',        'unidad_medida' => 'L',      'cantidad_disponible' => 20.000, 'existencia_minima' => 5.000],
            ['nombre' => 'Harina de trigo',       'unidad_medida' => 'kg',     'cantidad_disponible' => 6.000,  'existencia_minima' => 1.000],
            // Papas y acompañamientos
            ['nombre' => 'Papas para freír',      'unidad_medida' => 'kg',     'cantidad_disponible' => 20.000, 'existencia_minima' => 5.000],
            ['nombre' => 'Cebolla',               'unidad_medida' => 'kg',     'cantidad_disponible' => 5.000,  'existencia_minima' => 1.000],
            // Panes
            ['nombre' => 'Pan brioche',           'unidad_medida' => 'piezas', 'cantidad_disponible' => 60.000, 'existencia_minima' => 10.000],
            // Lácteos
            ['nombre' => 'Queso cheddar',         'unidad_medida' => 'kg',     'cantidad_disponible' => 3.000,  'existencia_minima' => 0.500],
            ['nombre' => 'Crema',                 'unidad_medida' => 'L',      'cantidad_disponible' => 2.000,  'existencia_minima' => 0.500],
            // Verduras
            ['nombre' => 'Lechuga',               'unidad_medida' => 'kg',     'cantidad_disponible' => 3.000,  'existencia_minima' => 0.500],
            ['nombre' => 'Jitomate',              'unidad_medida' => 'kg',     'cantidad_disponible' => 4.000,  'existencia_minima' => 1.000],
            // Salsas base
            ['nombre' => 'Salsa BBQ',             'unidad_medida' => 'mL',     'cantidad_disponible' => 3000.000, 'existencia_minima' => 500.000],
            ['nombre' => 'Salsa búfalo',          'unidad_medida' => 'mL',     'cantidad_disponible' => 3000.000, 'existencia_minima' => 500.000],
            ['nombre' => 'Chile habanero',        'unidad_medida' => 'g',      'cantidad_disponible' => 500.000, 'existencia_minima' => 100.000],
            ['nombre' => 'Mango (pulpa)',         'unidad_medida' => 'g',      'cantidad_disponible' => 2000.000, 'existencia_minima' => 500.000],
            // Bebidas
            ['nombre' => 'Refresco (lata)',       'unidad_medida' => 'piezas', 'cantidad_disponible' => 120.000, 'existencia_minima' => 24.000],
            ['nombre' => 'Agua natural (botella)','unidad_medida' => 'piezas', 'cantidad_disponible' => 60.000,  'existencia_minima' => 12.000],
            ['nombre' => 'Limón',                 'unidad_medida' => 'piezas', 'cantidad_disponible' => 100.000, 'existencia_minima' => 20.000],
            ['nombre' => 'Azúcar',                'unidad_medida' => 'kg',     'cantidad_disponible' => 5.000,   'existencia_minima' => 1.000],
        ];

        foreach ($ingredientes as $data) {
            Ingrediente::firstOrCreate(
                ['nombre' => $data['nombre']],
                [
                    'unidad_medida'       => $data['unidad_medida'],
                    'cantidad_disponible' => $data['cantidad_disponible'],
                    'existencia_minima'   => $data['existencia_minima'],
                ]
            );
        }
    }
}
