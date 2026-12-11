<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistroRolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_registro_activa_la_cuenta_con_el_rol_elegido(): void
    {
        $this->get(route('registro'))->assertOk()
            ->assertSee('Selecciona un rol')->assertSee('Administrador')->assertSee('Mesero')->assertSee('Cocina');

        $destinos = [
            'admin' => route('reportes.show', 'ventas-diarias'),
            'mesero' => route('mesas.index'),
            'cocina' => route('cocina.index'),
        ];
        foreach (User::ROLES as $rol => $nombre) {
            $correo = $rol.'@example.test';
            $this->post(route('registro.store'), [
                'name' => $nombre,
                'email' => $correo,
                'rol' => $rol,
                'password' => 'Restaurante123',
                'password_confirmation' => 'Restaurante123',
            ])->assertRedirect(route('inicio'));

            $usuario = User::where('email', $correo)->sole();
            $this->assertSame($rol, $usuario->rol);
            $this->assertTrue($usuario->activo);
            $this->assertAuthenticatedAs($usuario);
            $this->get($destinos[$rol])->assertOk();
            $this->post(route('logout'))->assertRedirect(route('login'));
        }
    }

    public function test_el_registro_exige_un_rol_valido(): void
    {
        $datos = [
            'name' => 'Personal',
            'email' => 'personal@example.test',
            'password' => 'Restaurante123',
            'password_confirmation' => 'Restaurante123',
        ];

        $this->postJson(route('registro.store'), $datos)->assertUnprocessable()->assertJsonValidationErrors('rol');
        $this->postJson(route('registro.store'), $datos + ['rol' => 'otro'])->assertUnprocessable()->assertJsonValidationErrors('rol');
        $this->assertDatabaseMissing('users', ['email' => $datos['email']]);
    }
}
