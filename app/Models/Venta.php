<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $fillable = [
        'pedido_id', 'user_id', 'metodo_pago_id', 'total', 'fecha_venta',
    ];

    protected $casts = [
        'total'       => 'decimal:2',
        'fecha_venta' => 'date',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }
}
