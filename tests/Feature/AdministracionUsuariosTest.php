<?php

namespace Tests\Feature;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministracionUsuariosTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_administrador_puede_eliminar_una_cuenta_sin_operaciones(): void
    {
        $admin = User::factory()->create(['rol' => 'admin', 'activo' => true]);
        $usuario = User::factory()->create(['rol' => 'mesero', 'activo' => true]);

        $this->actingAs($admin)->get(route('usuarios.show', $usuario))->assertOk()
            ->assertSee(route('usuarios.destroy', $usuario));
        $this->delete(route('usuarios.destroy', $usuario))->assertRedirect(route('usuarios.index'))
            ->assertSessionHas('success');
        $this->assertModelMissing($usuario);
        $this->delete(route('usuarios.destroy', $admin))->assertSessionHas('error');
        $this->assertModelExists($admin);
    }

    public function test_una_cuenta_con_pedidos_puede_desactivarse_conservando_su_historial(): void
    {
        $admin = User::factory()->create(['rol' => 'admin', 'activo' => true]);
        $mesero = User::factory()->create(['rol' => 'mesero', 'activo' => true]);
        $mesa = Mesa::create(['numero' => 1, 'capacidad' => 4, 'estado' => 'ocupada']);
        $pedido = Pedido::create(['mesa_id' => $mesa->id, 'user_id' => $mesero->id]);

        $this->actingAs($admin)->get(route('usuarios.index'))->assertOk()
            ->assertSee('Cuenta con historial')->assertSee(route('usuarios.desactivar', $mesero));
        $this->delete(route('usuarios.destroy', $mesero))->assertSessionHas('error');
        $this->patch(route('usuarios.desactivar', $mesero))->assertRedirect(route('usuarios.index'))
            ->assertSessionHas('success');
        $this->assertFalse($mesero->refresh()->activo);
        $this->assertModelExists($pedido);
        $this->actingAs($mesero)->get(route('pedidos.index'))->assertRedirect(route('login'));
    }
}
