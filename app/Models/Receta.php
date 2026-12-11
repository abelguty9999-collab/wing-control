<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'recetas';

    public $timestamps = false;

    protected $fillable = ['ingrediente_id', 'cantidad'];

    protected $casts = ['cantidad' => 'decimal:3'];

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class);
    }

    public function cantidadEnMilesimas(): int
    {
        return (int) round((float) $this->cantidad * 1000);
    }
}
