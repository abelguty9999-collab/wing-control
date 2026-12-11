<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    use HasFactory;

    protected $table = 'ingredientes';

    protected $fillable = [
        'nombre',
        'unidad_medida',
        'cantidad_disponible',
        'existencia_minima',
    ];

    protected $casts = [
        'cantidad_disponible' => 'decimal:3',
        'existencia_minima'   => 'decimal:3',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function recetas()
    {
        return $this->hasMany(\App\Models\Receta::class, 'ingrediente_id');
    }

    public function movimientos()
    {
        return $this->hasMany(\App\Models\MovimientoInventario::class, 'ingrediente_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function stockBajo(): bool
    {
        return $this->cantidad_disponible <= $this->existencia_minima;
    }

    public function existenciaEnMilesimas(): int
    {
        return (int) round((float) $this->cantidad_disponible * 1000);
    }
}
