<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salsa extends Model
{
    use HasFactory;

    protected $table = 'salsas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'nivel_picante',
        'activa',
    ];

    protected $casts = [
        'nivel_picante' => 'integer',
        'activa'        => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_salsa');
    }

    public function detallesPedido()
    {
        return $this->belongsToMany(DetallePedido::class, 'detalle_pedido_salsa', 'salsa_id', 'detalle_pedido_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function nivelEtiqueta(): string
    {
        return match ($this->nivel_picante) {
            1 => 'Suave',
            2 => 'Medio',
            3 => 'Picante',
            4 => 'Muy picante',
            5 => 'Extremo',
            default => 'Desconocido',
        };
    }
}
