<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    use HasFactory;

    protected $table = 'mesas';

    protected $fillable = [
        'numero',
        'capacidad',
        'estado',
    ];

    protected $casts = [
        'numero'    => 'integer',
        'capacidad' => 'integer',
    ];

    // Estados válidos
    const ESTADOS = ['disponible', 'ocupada', 'reservada'];

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'mesa_id');
    }

    public function pedidoActivo()
    {
        return $this->hasOne(\App\Models\Pedido::class, 'mesa_id')
            ->whereNotIn('estado', ['entregado']);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function estaDisponible(): bool
    {
        return $this->estado === 'disponible';
    }

    public function badgeClase(): string
    {
        return match ($this->estado) {
            'disponible' => 'success',
            'ocupada'    => 'danger',
            'reservada'  => 'warning',
            default      => 'secondary',
        };
    }
}
