<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedidos';

    protected $fillable = [
        'pedido_id', 'producto_id', 'cantidad',
        'precio_unitario', 'subtotal', 'observaciones',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'subtotal'        => 'decimal:2',
        'cantidad'        => 'integer',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function salsas()
    {
        return $this->belongsToMany(Salsa::class, 'detalle_pedido_salsa',
                                    'detalle_pedido_id', 'salsa_id');
    }
}
