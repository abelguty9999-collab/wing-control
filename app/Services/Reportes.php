<?php

namespace App\Services;

use App\Models\DetallePedido;
use App\Models\Ingrediente;
use App\Models\MetodoPago;
use App\Models\MovimientoInventario;
use App\Models\Pedido;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class Reportes
{
    public const TITULOS = [
        'ventas-diarias' => 'Ventas diarias',
        'productos-mas-vendidos' => 'Productos más vendidos',
        'inventario' => 'Inventario',
        'ventas-por-mesero' => 'Ventas por mesero',
        'cierre-de-caja' => 'Cierre de caja',
    ];

    public const DIARIOS = ['ventas-diarias', 'cierre-de-caja'];

    public const EXPORTABLES = ['ventas-diarias', 'productos-mas-vendidos', 'inventario', 'cierre-de-caja'];

    public function generar(string $tipo, string $desde, string $hasta): array
    {
        $finExclusivo = Carbon::parse($hasta)->addDay()->toDateString();
        $ventas = Venta::where('fecha_venta', '>=', $desde)->where('fecha_venta', '<', $finExclusivo);

        return match ($tipo) {
            'ventas-diarias' => $this->ventasDiarias($ventas, $desde, $finExclusivo),
            'productos-mas-vendidos' => [
                'resumen' => [],
                'tablas' => [$this->productos($ventas)],
            ],
            'inventario' => $this->inventario($desde, $finExclusivo),
            'ventas-por-mesero' => $this->meseros($ventas, $desde, $finExclusivo),
            'cierre-de-caja' => [
                'resumen' => $this->resumenVentas($ventas),
                'tablas' => [$this->pagos($ventas)],
            ],
        };
    }

    private function ventasDiarias(Builder $ventas, string $desde, string $finExclusivo): array
    {
        $resumen = [
            'Pedidos registrados' => number_format(Pedido::where('created_at', '>=', $desde)
                ->where('created_at', '<', $finExclusivo)->count()),
        ] + $this->resumenVentas($ventas);

        $cobros = (clone $ventas)->with(['pedido.mesa', 'metodoPago'])->orderBy('ventas.id')->get();

        return [
            'resumen' => $resumen,
            'tablas' => [
                $this->tabla('Detalle de ventas', ['Venta', 'Pedido', 'Mesa', 'Método de pago', 'Importe'], $cobros->map(
                    fn (Venta $venta) => [
                        '#'.$venta->id, '#'.$venta->pedido_id, $venta->pedido->mesa->numero,
                        $venta->metodoPago->nombre, $this->dinero($venta->total),
                    ]
                )),
                $this->productos($ventas),
                $this->pagos($ventas),
            ],
        ];
    }

    private function resumenVentas(Builder $ventas): array
    {
        $totales = (clone $ventas)->selectRaw('COUNT(*) AS pedidos, COALESCE(SUM(total), 0) AS ingresos')->first();

        return [
            'Pedidos cobrados' => number_format($totales->pedidos),
            'Ingresos cobrados' => $this->dinero($totales->ingresos),
        ];
    }

    private function productos(Builder $ventas): array
    {
        $productos = DetallePedido::query()
            ->join('productos', 'productos.id', '=', 'detalle_pedidos.producto_id')
            ->whereIn('detalle_pedidos.pedido_id', (clone $ventas)->select('ventas.pedido_id'))
            ->select('productos.nombre')
            ->selectRaw('SUM(detalle_pedidos.cantidad) AS unidades')
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('unidades')->orderBy('productos.nombre')->orderBy('productos.id')->get();

        return $this->tabla('Productos vendidos', ['Producto', 'Unidades vendidas'], $productos->map(
            fn ($producto) => [$producto->nombre, number_format($producto->unidades)]
        ));
    }

    private function pagos(Builder $ventas): array
    {
        $totales = (clone $ventas)->select('metodo_pago_id')
            ->selectRaw('COUNT(*) AS cobros, SUM(total) AS ingresos')->groupBy('metodo_pago_id');
        $metodos = MetodoPago::query()
            ->leftJoinSub($totales, 'totales', 'totales.metodo_pago_id', '=', 'metodos_pago.id')
            ->where(fn ($q) => $q->where('metodos_pago.activo', true)->orWhereNotNull('totales.cobros'))
            ->orderBy('metodos_pago.nombre')
            ->get(['metodos_pago.nombre', 'totales.cobros', 'totales.ingresos']);

        return $this->tabla('Ingresos por método de pago', ['Método de pago', 'Cobros', 'Importe'], $metodos->map(
            fn ($metodo) => [$metodo->nombre, number_format($metodo->cobros ?? 0), $this->dinero($metodo->ingresos ?? 0)]
        ));
    }

    private function inventario(string $desde, string $finExclusivo): array
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        $movimientos = MovimientoInventario::with(['ingrediente', 'user'])
            ->where('created_at', '>=', $desde)->where('created_at', '<', $finExclusivo)
            ->orderByDesc('created_at')->orderByDesc('id')->get();

        return [
            'resumen' => [
                'Ingredientes' => number_format($ingredientes->count()),
                'En el mínimo o por debajo' => number_format($ingredientes->filter->stockBajo()->count()),
                'Entradas del período' => number_format($movimientos->where('tipo', 'entrada')->count()),
                'Salidas del período' => number_format($movimientos->where('tipo', 'salida')->count()),
            ],
            'tablas' => [
                $this->tabla('Existencias actuales', ['Ingrediente', 'Unidad', 'Existencia', 'Mínimo', 'Estado'], $ingredientes->map(
                    fn (Ingrediente $ingrediente) => [
                        $ingrediente->nombre, $ingrediente->unidad_medida, number_format($ingrediente->cantidad_disponible, 3),
                        number_format($ingrediente->existencia_minima, 3), $ingrediente->stockBajo() ? 'Stock bajo' : 'Normal',
                    ]
                )),
                $this->tabla('Movimientos del período', ['Fecha', 'Ingrediente', 'Tipo', 'Cantidad', 'Registró', 'Motivo'], $movimientos->map(
                    fn (MovimientoInventario $mov) => [
                        $mov->created_at->format('d/m/Y H:i'), $mov->ingrediente->nombre, ucfirst($mov->tipo),
                        number_format($mov->cantidad, 3).' '.$mov->ingrediente->unidad_medida, $mov->user->name, $mov->motivo ?? '',
                    ]
                ), [14, 19, 9, 13, 16, 29]),
            ],
        ];
    }

    private function meseros(Builder $ventas, string $desde, string $finExclusivo): array
    {
        $pedidos = Pedido::where('created_at', '>=', $desde)->where('created_at', '<', $finExclusivo)
            ->select('user_id')->selectRaw('COUNT(*) AS atendidos')->groupBy('user_id');
        $cobros = (clone $ventas)->join('pedidos', 'pedidos.id', '=', 'ventas.pedido_id')
            ->select('pedidos.user_id')->selectRaw('COUNT(*) AS cobrados, SUM(ventas.total) AS ingresos')
            ->groupBy('pedidos.user_id');

        $meseros = User::query()
            ->leftJoinSub($pedidos, 'pedidos_periodo', 'pedidos_periodo.user_id', '=', 'users.id')
            ->leftJoinSub($cobros, 'cobros_periodo', 'cobros_periodo.user_id', '=', 'users.id')
            ->where(fn ($q) => $q->where('users.rol', 'mesero')
                ->orWhereNotNull('pedidos_periodo.atendidos')->orWhereNotNull('cobros_periodo.cobrados'))
            ->orderBy('users.name')->orderBy('users.id')
            ->get(['users.name', 'pedidos_periodo.atendidos', 'cobros_periodo.cobrados', 'cobros_periodo.ingresos']);

        return [
            'resumen' => $this->resumenVentas($ventas),
            'tablas' => [$this->tabla('Atención y ventas por mesero', ['Mesero', 'Pedidos atendidos', 'Pedidos cobrados', 'Importe'], $meseros->map(
                fn ($mesero) => [
                    $mesero->name, number_format($mesero->atendidos ?? 0),
                    number_format($mesero->cobrados ?? 0), $this->dinero($mesero->ingresos ?? 0),
                ]
            ))],
        ];
    }

    private function tabla(string $titulo, array $columnas, iterable $filas, array $anchos = []): array
    {
        return compact('titulo', 'columnas', 'filas', 'anchos');
    }

    private function dinero(string|int $total): string
    {
        return '$'.number_format($total, 2).' MXN';
    }
}
