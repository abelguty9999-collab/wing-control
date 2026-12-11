<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\AppServiceProvider;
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

    public function test_salir_invalida_la_sesion_y_conserva_https_detras_del_proxy(): void
    {
        config(['app.url' => 'https://wingcontrol.example']);
        $this->app->getProvider(AppServiceProvider::class)->boot();
        $usuario = User::factory()->create(['rol' => 'mesero', 'activo' => true]);

        $this->actingAs($usuario)->get('http://wingcontrol.example/')
            ->assertOk()->assertSee('<form action="/logout" method="POST"', false);
        $this->post('http://wingcontrol.example/logout')->assertRedirect('https://wingcontrol.example/login');
        $this->assertGuest();
        $this->get('http://wingcontrol.example/mesas')->assertRedirect('https://wingcontrol.example/login');
    }
}
