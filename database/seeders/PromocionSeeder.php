<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Promocion;
use Illuminate\Database\Seeder;

class PromocionSeeder extends Seeder
{
    public function run(): void
    {
        // Promo 1 - Combo Alitas + Refresco precio fijo
        $promo1 = Promocion::firstOrCreate(
            ['nombre' => 'Combo Alitas + Refresco'],
            [
                'descripcion'     => 'Orden de alitas BBQ de 6 piezas con refresco incluido.',
                'tipo_descuento'  => 'precio_fijo',
                'valor_descuento' => 110.00,
                'fecha_inicio'    => today(),
                'fecha_fin'       => today()->addDays(30),
                'activa'          => true,
            ]
        );
        $alitas = Producto::where('nombre', 'like', '%Alitas BBQ%')->first();
        $refresco = Producto::where('nombre', 'like', '%Refresco%')->first();
        if ($alitas && $refresco) {
            $promo1->productos()->syncWithoutDetaching([
                $alitas->id   => ['cantidad' => 1],
                $refresco->id => ['cantidad' => 1],
            ]);
        }

        // Promo 2 - Descuento 10% boneless
        $promo2 = Promocion::firstOrCreate(
            ['nombre' => 'Martes de Boneless 10% OFF'],
            [
                'descripcion'     => '10% de descuento en cualquier orden de boneless los martes.',
                'tipo_descuento'  => 'porcentaje',
                'valor_descuento' => 10.00,
                'fecha_inicio'    => today(),
                'fecha_fin'       => today()->addDays(60),
                'activa'          => true,
            ]
        );
        $boneless = Producto::where('nombre', 'like', '%Boneless BBQ%')->first();
        if ($boneless) {
            $promo2->productos()->syncWithoutDetaching([
                $boneless->id => ['cantidad' => 1],
            ]);
        }
    }
}
