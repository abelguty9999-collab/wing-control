<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Salsa;
use App\Models\Venta;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->esAdmin()) {
            return view('dashboard');
        }

        $hoy = today();
        $fecha = $hoy->toDateString();
        $manana = $hoy->copy()->addDay();
        $ventasDia = Venta::where('fecha_venta', '>=', $fecha)->where('fecha_venta', '<', $manana->toDateString())
            ->selectRaw('COUNT(*) AS cantidad, COALESCE(SUM(total), 0) AS ingresos')
            ->first();
        $pedidosDia = Pedido::where('created_at', '>=', $hoy)
            ->where('created_at', '<', $manana)
            ->count();
        $productosMasVendidos = Producto::query()
            ->join('detalle_pedidos', 'detalle_pedidos.producto_id', '=', 'productos.id')
            ->join('ventas', 'ventas.pedido_id', '=', 'detalle_pedidos.pedido_id')
            ->where('ventas.fecha_venta', '>=', $fecha)->where('ventas.fecha_venta', '<', $manana->toDateString())
            ->select('productos.id', 'productos.nombre')
            ->selectRaw('SUM(detalle_pedidos.cantidad) AS unidades')
            ->groupBy('productos.id', 'productos.nombre')
            ->orderByDesc('unidades')
            ->orderBy('productos.nombre')
            ->orderBy('productos.id')
            ->limit(5)
            ->get();

        $totalCategorias      = Categoria::count();
        $totalProductos       = Producto::count();
        $productosDisponibles = Producto::where('disponible', true)
            ->whereDoesntHave('recetas', fn ($receta) => $receta->whereHas('ingrediente',
                fn ($ingrediente) => $ingrediente->whereColumn('ingredientes.cantidad_disponible', '<', 'recetas.cantidad')
            ))
            ->count();
        $totalSalsas          = Salsa::count();
        $totalIngredientes    = Ingrediente::count();
        $ingredientesStockBajo = Ingrediente::whereRaw('cantidad_disponible <= existencia_minima')->count();
        $totalMesas           = Mesa::count();
        $mesasDisponibles     = Mesa::where('estado', 'disponible')->count();
        $mesasOcupadas        = Mesa::where('estado', 'ocupada')->count();

        return view('dashboard', compact(
            'hoy',
            'fecha',
            'ventasDia',
            'pedidosDia',
            'productosMasVendidos',
            'totalCategorias',
            'totalProductos',
            'productosDisponibles',
            'totalSalsas',
            'totalIngredientes',
            'ingredientesStockBajo',
            'totalMesas',
            'mesasDisponibles',
            'mesasOcupadas'
        ));
    }
}
