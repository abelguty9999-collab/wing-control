<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'disponible',
    ];

    protected $casts = [
        'precio'     => 'decimal:2',
        'disponible' => 'boolean',
    ];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function salsas()
    {
        return $this->belongsToMany(Salsa::class, 'producto_salsa');
    }

    public function promociones()
    {
        return $this->belongsToMany(\App\Models\Promocion::class, 'producto_promocion')
                    ->withPivot('cantidad');
    }

    public function detallesPedido()
    {
        return $this->hasMany(\App\Models\DetallePedido::class, 'producto_id');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'producto_id');
    }

    public function porcionesDisponibles(): ?int
    {
        return $this->recetas->min(
            fn (Receta $receta) => intdiv(
                max(0, $receta->ingrediente->existenciaEnMilesimas()),
                $receta->cantidadEnMilesimas()
            )
        );
    }
}
