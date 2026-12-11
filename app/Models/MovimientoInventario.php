<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'ingrediente_id', 'tipo', 'cantidad',
        'motivo', 'pedido_id', 'user_id',
    ];

    protected $casts = [
        'cantidad' => 'decimal:3',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'ingrediente_id');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
