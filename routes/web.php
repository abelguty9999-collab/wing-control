<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SalsaController;
use App\Http\Controllers\IngredienteController;
use App\Http\Controllers\MetodoPagoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ReporteController;
use App\Services\Reportes;

// ─── Autenticación (rutas públicas) ──────────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/registro', [AuthController::class, 'showRegistration'])->name('registro');
    Route::post('/registro', [AuthController::class, 'register'])->name('registro.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ─── Rutas protegidas (requieren login) ──────────────────────────────────────

Route::middleware('auth')->group(function () {

    // Dashboard — todos los roles
    Route::get('/', [DashboardController::class, 'index'])->middleware('rol')->name('inicio');

    Route::get('mesas', [MesaController::class, 'index'])
        ->middleware('rol:admin,mesero')
        ->name('mesas.index');

    // ── Catálogos y administración — solo admin ───────────────────────────────

    Route::middleware('rol:admin')->group(function () {

        Route::resource('categorias', CategoriaController::class)
            ->parameters(['categorias' => 'categoria']);

        Route::resource('productos', ProductoController::class)
            ->parameters(['productos' => 'producto']);

        Route::resource('salsas', SalsaController::class)
            ->parameters(['salsas' => 'salsa']);

        Route::resource('ingredientes', IngredienteController::class)
            ->parameters(['ingredientes' => 'ingrediente']);

        Route::resource('metodos-pago', MetodoPagoController::class)
            ->parameters(['metodos-pago' => 'metodosPago']);

        Route::resource('mesas', MesaController::class)
            ->except('index')
            ->parameters(['mesas' => 'mesa']);

        Route::resource('usuarios', UserController::class)
            ->parameters(['usuarios' => 'usuario']);
        Route::patch('usuarios/{usuario}/desactivar', [UserController::class, 'desactivar'])
            ->name('usuarios.desactivar');

        Route::resource('promociones', PromocionController::class)
            ->parameters(['promociones' => 'promocion']);

        Route::get('reportes', fn () => redirect()->route('reportes.show', 'ventas-diarias'))
            ->name('reportes.index');
        Route::get('reportes/{tipo}', [ReporteController::class, 'show'])
            ->whereIn('tipo', array_keys(Reportes::TITULOS))->name('reportes.show');
        Route::get('reportes/{tipo}/pdf', [ReporteController::class, 'pdf'])
            ->whereIn('tipo', Reportes::EXPORTABLES)->name('reportes.pdf');

    });

    // ── Pedidos — admin y mesero ──────────────────────────────────────────────

    Route::middleware('rol:admin,mesero')->group(function () {

        Route::resource('pedidos', PedidoController::class)
            ->parameters(['pedidos' => 'pedido']);

        Route::patch('pedidos/{pedido}/estado', [PedidoController::class, 'cambiarEstado'])
            ->name('pedidos.cambiarEstado');

    });

    // ── Cocina — admin y cocina ───────────────────────────────────────────────

    Route::middleware('rol:admin,cocina')->group(function () {

        Route::get('/cocina', [CocinaController::class, 'index'])->name('cocina.index');
        Route::patch('/cocina/{pedido}/avanzar', [CocinaController::class, 'avanzarEstado'])
            ->name('cocina.avanzar');

    });

    // ── Inventario — solo admin ───────────────────────────────────────────────

    Route::middleware('rol:admin')->group(function () {

        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/movimientos', [InventarioController::class, 'movimientos'])->name('inventario.movimientos');
        Route::get('/inventario/entrada', [InventarioController::class, 'crearEntrada'])->name('inventario.entrada');
        Route::post('/inventario/entrada', [InventarioController::class, 'registrarEntrada'])->name('inventario.entrada.store');
        Route::get('/inventario/salida', [InventarioController::class, 'crearSalida'])->name('inventario.salida');
        Route::post('/inventario/salida', [InventarioController::class, 'registrarSalida'])->name('inventario.salida.store');

    });

    // ── Ventas — admin y mesero ───────────────────────────────────────────────

    Route::middleware('rol:admin,mesero')->group(function () {

        Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
        Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
        Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
        Route::get('/ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');

    });

});
