<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Mesa;
use App\Models\MetodoPago;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Salsa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperacionRestauranteTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_pedido_con_receta_y_combo_se_refleja_en_los_reportes_al_cobrarlo(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 11)->setTime(13, 0));
        $admin = User::factory()->create(['rol' => 'admin', 'activo' => true, 'name' => 'Administración']);
        $cocina = User::factory()->create(['rol' => 'cocina', 'activo' => true]);
        $this->post(route('registro.store'), [
            'name' => 'Mesera de prueba',
            'email' => 'mesera@example.test',
            'rol' => 'mesero',
            'password' => 'Restaurante123',
            'password_confirmation' => 'Restaurante123',
        ])->assertRedirect(route('inicio'));
        $mesera = User::where('email', 'mesera@example.test')->sole();
        $this->assertAuthenticatedAs($mesera);

        $this->actingAs($admin);
        $this->post(route('categorias.store'), ['nombre' => 'Menú', 'estado' => true])->assertSessionHasNoErrors();
        $this->post(route('salsas.store'), [
            'nombre' => 'Salsa de limón', 'descripcion' => 'Salsa de prueba', 'activa' => true, 'nivel_picante' => 1,
        ])->assertSessionHasNoErrors();
        $this->post(route('ingredientes.store'), [
            'nombre' => 'Pollo', 'unidad_medida' => 'kg', 'cantidad_disponible' => 2, 'existencia_minima' => '1.750',
        ])->assertSessionHasNoErrors();
        $this->post(route('mesas.store'), ['numero' => 7, 'capacidad' => 4, 'estado' => 'disponible'])->assertSessionHasNoErrors();
        $this->post(route('metodos-pago.store'), ['nombre' => 'Tarjeta', 'activo' => true])->assertRedirect(route('metodos-pago.index'));
        $ingrediente = Ingrediente::sole();
        $categoria = Categoria::sole();
        $mesa = Mesa::sole();
        $salsa = Salsa::sole();
        $metodo = MetodoPago::sole();
        $this->get(route('productos.create'))->assertOk()->assertSee('Salsas para este producto');
        $this->post(route('inventario.entrada.store'), [
            'ingrediente_id' => $ingrediente->id, 'cantidad' => '0.125',
        ])->assertRedirect(route('inventario.index'));
        $this->post(route('inventario.salida.store'), [
            'ingrediente_id' => $ingrediente->id, 'cantidad' => '0.125',
        ])->assertRedirect(route('inventario.index'));
        $this->postJson(route('inventario.salida.store'), [
            'ingrediente_id' => $ingrediente->id, 'cantidad' => 3,
        ])->assertUnprocessable()->assertJsonValidationErrors('cantidad');
        $this->post(route('productos.store'), [
            'nombre' => 'Alitas', 'categoria_id' => $categoria->id, 'precio' => 120,
            'disponible' => true, 'receta' => [$ingrediente->id => '0.250'], 'salsas' => [$salsa->id],
        ])->assertSessionHasNoErrors();
        $alitas = Producto::sole();
        $this->get(route('productos.show', $alitas))->assertOk()->assertSee('8 porciones por inventario');
        $this->get(route('inventario.index'))->assertOk()->assertSee('Porciones por producto')
            ->assertSee('8 porciones por inventario')->assertSee('0.250 kg por porción')->assertSee('2.000 kg en inventario');
        $this->get(route('inventario.movimientos', ['tipo' => 'entrada']))->assertOk()->assertSee('0.125');
        $this->get(route('inventario.index', ['tipo' => 'entrada']))
            ->assertRedirect(route('inventario.movimientos', ['tipo' => 'entrada']));
        $bebida = Producto::create([
            'nombre' => 'Bebida', 'categoria_id' => $categoria->id, 'precio' => 30, 'disponible' => true,
        ]);
        $this->post(route('promociones.store'), [
            'nombre' => 'Alitas y bebida', 'tipo_descuento' => 'precio_fijo', 'valor_descuento' => 135,
            'fecha_inicio' => '2026-12-11', 'fecha_fin' => '2026-12-11', 'activa' => true,
            'productos' => [$alitas->id, $bebida->id],
        ])->assertSessionHasNoErrors();
        $promo = \App\Models\Promocion::sole();
        $this->get(route('promociones.create'))->assertOk()->assertSee('Combo a precio fijo')->assertSee('Precio del combo');
        $this->get(route('promociones.show', $promo))->assertOk()->assertSee('Precio del combo')->assertSee('$135.00');

        $this->actingAs($mesera)->get(route('mesas.index'))->assertOk()->assertSee('Mesa 7');
        $this->get(route('pedidos.create'))->assertOk()
            ->assertSee('data-salsas="'.$salsa->id.'"', false)
            ->assertSee('Combos y promociones')->assertSee('Agregar combo')->assertSee('1 × Alitas');
        $this->get(route('reportes.show', 'ventas-diarias'))->assertForbidden();
        $this->get(route('reportes.pdf', 'ventas-diarias'))->assertForbidden();
        $this->post(route('pedidos.store'), [
            'mesa_id' => $mesa->id, 'promocion_id' => $promo->id,
            'items' => [
                ['producto_id' => $alitas->id, 'cantidad' => 1, 'salsas' => [$salsa->id], 'observaciones' => 'Sin cebolla'],
                ['producto_id' => $bebida->id, 'cantidad' => 1],
            ],
        ])->assertRedirect(route('pedidos.index'));
        $pedido = Pedido::sole();
        $this->assertSame('135.00', $pedido->total);
        $this->assertSame('ocupada', $mesa->refresh()->estado);
        $this->assertSame('1.750', $ingrediente->refresh()->cantidad_disponible);
        $this->assertSame(7, $alitas->fresh('recetas.ingrediente')->porcionesDisponibles());
        $this->get(route('pedidos.edit', $pedido))->assertOk()->assertSee('data-porciones', false);

        $avance = route('cocina.avanzar', $pedido);
        $this->actingAs($cocina)->get(route('cocina.index'))->assertOk()->assertSee('Sin cebolla');
        $this->patch($avance)->assertSessionHasNoErrors();
        $this->assertSame('en_preparacion', $pedido->refresh()->estado);
        $this->patch($avance)->assertSessionHasNoErrors();
        $this->assertSame('listo', $pedido->refresh()->estado);
        $this->actingAs($mesera)->patch(route('pedidos.cambiarEstado', $pedido), ['estado' => 'entregado'])->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('ventas.store'), [
            'pedido_id' => $pedido->id, 'metodo_pago_id' => $metodo->id,
        ])->assertRedirect(route('ventas.index'));
        $this->assertSame('disponible', $mesa->refresh()->estado);
        $this->get(route('inventario.index'))->assertOk()->assertSee('7 porciones por inventario')->assertSee('1.750 kg en inventario');
        $this->get(route('productos.show', $alitas))->assertOk()->assertSee('7 porciones por inventario');
        $this->get(route('inicio'))->assertOk()->assertSee('Ingresos del día')->assertSee('$135.00');
        $this->get(route('ventas.index', [
            'desde' => '2026-12-11', 'hasta' => '2026-12-11', 'mesa_id' => $mesa->id,
            'mesero_id' => $mesera->id, 'producto_id' => $alitas->id,
        ]))->assertOk()->assertSee('Mesera de prueba')->assertSee('$135.00');

        $this->get(route('reportes.show', 'ventas-diarias'))->assertOk()->assertSee('Tarjeta')->assertSee('Alitas')->assertSee('$135.00')
            ->assertSee('href="/reportes/ventas-diarias/pdf?fecha=2026-12-11"', false);
        $this->get(route('reportes.show', 'productos-mas-vendidos'))->assertOk()->assertSee('Unidades vendidas')->assertSee('Bebida');
        $this->get(route('reportes.show', 'inventario'))->assertOk()->assertSee('Stock bajo')->assertSee('0.250 kg');
        $this->get(route('reportes.show', 'ventas-por-mesero'))->assertOk()
            ->assertSee('Mesera de prueba')->assertSee('$135.00')->assertDontSee('>Administración</td>', false);
        $this->get(route('reportes.show', 'cierre-de-caja'))->assertOk()->assertSee('Tarjeta')->assertSee('$135.00');
        $this->get(route('reportes.show', ['tipo' => 'cierre-de-caja', 'fecha' => '2026-12-10']))
            ->assertOk()->assertSee('$0.00');
        $this->delete(route('metodos-pago.destroy', $metodo))->assertRedirect(route('metodos-pago.index'))->assertSessionHas('error');
        $this->delete(route('mesas.destroy', $mesa))->assertRedirect(route('mesas.index'))->assertSessionHas('error');
        $this->delete(route('salsas.destroy', $salsa))->assertRedirect(route('salsas.index'))->assertSessionHas('error');

        foreach (['ventas-diarias', 'inventario', 'productos-mas-vendidos', 'cierre-de-caja'] as $tipo) {
            $respuesta = $this->get(route('reportes.pdf', $tipo))
                ->assertOk()->assertHeader('Content-Type', 'application/pdf')
                ->assertHeader('Content-Disposition', 'attachment; filename="'.$tipo.'-2026-12-11.pdf"');
            $this->assertStringStartsWith('%PDF-', $respuesta->getContent());
        }
    }
}
