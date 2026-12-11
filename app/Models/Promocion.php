<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class Promocion extends Model
{
    use HasFactory;

    protected $table = 'promociones';

    protected $fillable = [
        'nombre', 'descripcion', 'tipo_descuento',
        'valor_descuento', 'fecha_inicio', 'fecha_fin', 'activa',
    ];

    protected $casts = [
        'valor_descuento' => 'decimal:2',
        'fecha_inicio'    => 'date',
        'fecha_fin'       => 'date',
        'activa'          => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_promocion')
                    ->withPivot('cantidad');
    }

    public function detallesPedido()
    {
        return $this->hasMany(DetallePedidoPromocion::class, 'promocion_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estaVigente(): bool
    {
        $hoy = Carbon::today();
        return $this->activa
            && $this->fecha_inicio->lte($hoy)
            && $this->fecha_fin->gte($hoy);
    }

    public function tipoEtiqueta(): string
    {
        return $this->tipo_descuento === 'porcentaje' ? 'Descuento porcentual' : 'Combo a precio fijo';
    }

    public function valorFormateado(): string
    {
        return $this->tipo_descuento === 'porcentaje'
            ? number_format($this->valor_descuento, 2) . '%'
            : '$' . number_format($this->valor_descuento, 2);
    }

    public function ajusteEnCentavos(Collection $detalles, int $subtotal): int
    {
        $productos = $this->productos;
        $esCombo = $this->tipo_descuento === 'precio_fijo';
        $valor = (int) round($this->valor_descuento * 100);

        if ($esCombo && $productos->isEmpty()) {
            throw ValidationException::withMessages([
                'promocion_id' => 'El combo seleccionado no tiene productos configurados.',
            ]);
        }

        if (!$esCombo && ($valor < 1 || $valor > 10000)) {
            throw ValidationException::withMessages([
                'promocion_id' => 'El porcentaje de descuento debe ser mayor a cero y como máximo 100%.',
            ]);
        }

        $base = $productos->isEmpty() ? $subtotal : 0;
        $porProducto = $detalles->groupBy('producto_id');

        foreach ($productos as $producto) {
            $lineas = $porProducto->get($producto->id, collect());
            $requeridas = $producto->pivot->cantidad;

            if ($lineas->sum('cantidad') < $requeridas) {
                throw ValidationException::withMessages([
                    'promocion_id' => "La promoción requiere {$requeridas} unidad(es) de {$producto->nombre}.",
                ]);
            }

            foreach ($lineas as $linea) {
                $cantidad = $esCombo ? min($requeridas, $linea->cantidad) : $linea->cantidad;
                $base += $cantidad * (int) round($linea->precio_unitario * 100);
                $requeridas -= $cantidad;
            }
        }

        return $esCombo ? $valor - $base : -(int) round($base * $valor / 10000);
    }

    // ─── Scope: solo vigentes ─────────────────────────────────────────────────

    public function scopeVigentes($query)
    {
        return $query->where('activa', true)
                     ->where('fecha_inicio', '<=', Carbon::today())
                     ->where('fecha_fin', '>=', Carbon::today());
    }
}
