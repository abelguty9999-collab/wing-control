<?php

namespace Database\Seeders;

use App\Models\Ingrediente;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RecetaSeeder extends Seeder
{
    public function run(): void
    {
        // Consumo estimado por porción, en la unidad del ingrediente.
        $alitas = ['Alitas de pollo' => '0.360', 'Aceite vegetal' => '0.020'];
        $boneless = [
            'Pechuga de pollo' => '0.250', 'Harina de trigo' => '0.025',
            'Pan molido' => '0.040', 'Aceite vegetal' => '0.025',
        ];
        $hamburguesa = [
            'Pan brioche' => 1, 'Carne de res molida' => '0.150', 'Lechuga' => '0.015',
            'Jitomate' => '0.030', 'Queso cheddar' => '0.020',
        ];
        $papas = ['Papas para freír' => '0.180', 'Aceite vegetal' => '0.020', 'Sal' => 2];

        $recetas = [
            'Agua de Jamaica' => ['Agua purificada' => '0.450', 'Flor de jamaica' => 8, 'Azúcar' => '0.025'],
            'Agua Natural' => ['Agua natural (botella)' => 1],
            'Alitas BBQ (6 pzas)' => $alitas + ['Salsa BBQ' => 45],
            'Alitas Búfalo (6 pzas)' => $alitas + ['Salsa búfalo' => 45],
            'Alitas Mango Habanero (6 pzas)' => $alitas + ['Mango (pulpa)' => 40, 'Chile habanero' => 3, 'Azúcar' => '0.005'],
            'Aros de Cebolla' => [
                'Cebolla' => '0.150', 'Harina de trigo' => '0.035', 'Pan molido' => '0.040',
                'Aceite vegetal' => '0.025',
            ],
            'Boneless BBQ (10 pzas)' => $boneless + ['Salsa BBQ' => 50],
            'Boneless Chipotle (10 pzas)' => $boneless + ['Chipotle en adobo' => 20, 'Crema' => '0.030'],
            'Boneless Miel Mostaza (10 pzas)' => $boneless + ['Miel' => 25, 'Mostaza' => 25],
            'Hamburguesa Clásica' => $hamburguesa,
            'Hamburguesa Doble Cheddar' => array_replace($hamburguesa, [
                'Carne de res molida' => '0.300', 'Queso cheddar' => '0.040',
            ]),
            'Hamburguesa Wing Especial' => $hamburguesa + [
                'Alitas de pollo' => '0.060', 'Aceite vegetal' => '0.010', 'Jalapeños encurtidos' => 20,
            ],
            'Limonada Natural' => ['Agua purificada' => '0.400', 'Limón' => 3, 'Azúcar' => '0.025'],
            'Orden Grande de Alitas (12 pzas)' => ['Alitas de pollo' => '0.720', 'Aceite vegetal' => '0.040'],
            'Papas con Queso' => $papas + ['Queso cheddar' => '0.045'],
            'Papas Fritas' => $papas,
            'Refresco' => ['Refresco (lata)' => 1],
        ];
        $nuevosIngredientes = [
            'Agua purificada' => 'L', 'Flor de jamaica' => 'g', 'Chipotle en adobo' => 'g',
            'Miel' => 'g', 'Mostaza' => 'g', 'Jalapeños encurtidos' => 'g', 'Sal' => 'g',
        ];

        DB::transaction(function () use ($recetas, $nuevosIngredientes) {
            $productos = Producto::whereIn('nombre', array_keys($recetas))->orderBy('id')->lockForUpdate()->get();
            $pendientes = $productos->filter(fn (Producto $producto) => $producto->recetas()->doesntExist());
            if ($pendientes->isEmpty()) {
                return;
            }

            $nombres = $pendientes->flatMap(fn (Producto $producto) => array_keys($recetas[$producto->nombre]))->unique();
            $ingredientes = Ingrediente::whereIn('nombre', $nombres)->get()->keyBy('nombre');
            foreach ($nombres->diff($ingredientes->keys()) as $nombre) {
                if (!isset($nuevosIngredientes[$nombre])) {
                    throw new RuntimeException("Falta el ingrediente «{$nombre}» del catálogo de inventario.");
                }

                $ingredientes[$nombre] = Ingrediente::firstOrCreate(['nombre' => $nombre], [
                    'unidad_medida' => $nuevosIngredientes[$nombre],
                    'cantidad_disponible' => 0,
                    'existencia_minima' => 0,
                ]);
            }

            foreach ($pendientes as $producto) {
                foreach ($recetas[$producto->nombre] as $nombre => $cantidad) {
                    $producto->recetas()->create([
                        'ingrediente_id' => $ingredientes[$nombre]->id, 'cantidad' => $cantidad,
                    ]);
                }
            }
        });
    }
}
