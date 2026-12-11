<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'activo'            => 'boolean',
        ];
    }

    // ─── Roles disponibles ────────────────────────────────────────────────────

    const ROLES = [
        'admin'   => 'Administrador',
        'mesero'  => 'Mesero',
        'cocina'  => 'Cocina',
    ];

    // ─── Helpers de rol ───────────────────────────────────────────────────────

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function esMesero(): bool
    {
        return $this->rol === 'mesero';
    }

    public function esCocina(): bool
    {
        return $this->rol === 'cocina';
    }

    public function tieneRol(string ...$roles): bool
    {
        return in_array($this->rol, $roles);
    }

    public function rolEtiqueta(): string
    {
        return self::ROLES[$this->rol] ?? $this->rol;
    }

    // ─── Relaciones ───────────────────────────────────────────────────────────

    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'user_id');
    }

    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class, 'user_id');
    }

    public function tieneOperaciones(): bool
    {
        return ($this->pedidos_exists ?? $this->pedidos()->exists())
            || ($this->ventas_exists ?? $this->ventas()->exists())
            || ($this->movimientos_inventario_exists ?? $this->movimientosInventario()->exists());
    }

    public function ventas()
    {
        return $this->hasMany(\App\Models\Venta::class, 'user_id');
    }
}
