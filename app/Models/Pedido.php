<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'mesa_id', 'user_id', 'estado',
        'observaciones', 'subtotal', 'total',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'total'    => 'decimal:2',
    ];

    const ESTADOS = ['pendiente', 'en_preparacion', 'listo', 'entregado'];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function mesa()
    {
        return $this->belongsTo(Mesa::class, 'mesa_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    public function venta()
    {
        return $this->hasOne(Venta::class, 'pedido_id');
    }

    public function promocionesAplicadas()
    {
        return $this->hasMany(DetallePedidoPromocion::class, 'pedido_id');
    }

    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'pedido_id');
    }

    public function scopeFiltrarPorAtencion(Builder $consulta, array $filtros): Builder
    {
        return $consulta
            ->when($filtros['mesa_id'] ?? null, fn ($q, $id) => $q->where('mesa_id', $id))
            ->when($filtros['mesero_id'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filtros['producto_id'] ?? null, fn ($q, $id) => $q->whereHas('detalles',
                fn ($detalle) => $detalle->where('producto_id', $id)
            ));
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estadoEtiqueta(): string
    {
        return match ($this->estado) {
            'pendiente'      => 'Pendiente',
            'en_preparacion' => 'En preparación',
            'listo'          => 'Listo',
            'entregado'      => 'Entregado',
            default          => $this->estado,
        };
    }

    public function estadoBadge(): string
    {
        return match ($this->estado) {
            'pendiente'      => 'warning',
            'en_preparacion' => 'primary',
            'listo'          => 'success',
            'entregado'      => 'secondary',
            default          => 'dark',
        };
    }

    public function estaCerrado(): bool
    {
        return $this->estado === 'entregado';
    }

    public function tienePago(): bool
    {
        return $this->venta()->exists();
    }

    // Recalcula subtotal y total a partir de los detalles y promociones
    public function recalcularTotales(?Promocion $promocion = null): void
    {
        $detalles = $this->detalles()->orderBy('id')->get();
        $subtotal = $detalles->sum(fn ($detalle) => (int) round($detalle->subtotal * 100));
        $ajuste = $promocion?->ajusteEnCentavos($detalles, $subtotal) ?? 0;

        $this->update([
            'subtotal' => $subtotal / 100,
            'total'    => ($subtotal + $ajuste) / 100,
        ]);

        if ($promocion) {
            $this->promocionesAplicadas()->create([
                'promocion_id' => $promocion->id,
                'precio_aplicado' => $promocion->valor_descuento,
            ]);
        }
    }

    public function ajustePromocionFormateado(): string
    {
        $ajuste = round($this->total - $this->subtotal, 2);
        $signo = $ajuste < 0 ? '−' : ($ajuste > 0 ? '+' : '');

        return $signo.'$'.number_format(abs($ajuste), 2);
    }
}
