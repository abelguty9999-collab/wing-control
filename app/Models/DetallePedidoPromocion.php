<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedidoPromocion extends Model
{
    protected $table = 'detalle_pedido_promocion';

    protected $fillable = [
        'pedido_id', 'promocion_id', 'precio_aplicado',
    ];

    protected $casts = [
        'precio_aplicado' => 'decimal:2',
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function promocion()
    {
        return $this->belongsTo(Promocion::class, 'promocion_id');
    }
}
