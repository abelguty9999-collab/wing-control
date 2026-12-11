<?php

namespace App\Http\Controllers;

use App\Http\Requests\HistorialRequest;
use App\Models\MetodoPago;
use App\Models\Pedido;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VentaController extends Controller
{
    public function index(HistorialRequest $request)
    {
        $filtros = $request->validated();
        $hoy = today()->toDateString();
        if ($filtros === []) {
            $filtros = ['desde' => $hoy, 'hasta' => $hoy];
        }

        $ventas = Venta::with(['pedido.mesa', 'pedido.user', 'metodoPago'])
            ->whereHas('pedido', fn ($q) => $q->filtrarPorAtencion($filtros))
            ->when($filtros['desde'] ?? null, fn ($q, $desde) => $q->where('fecha_venta', '>=', $desde))
            ->when($filtros['hasta'] ?? null, fn ($q, $hasta) => $q->where('fecha_venta', '<', Carbon::parse($hasta)->addDay()->toDateString()))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalDia = Venta::where('fecha_venta', '>=', $hoy)
            ->where('fecha_venta', '<', today()->addDay()->toDateString())->sum('total');

        return view('ventas.index', compact('ventas', 'filtros', 'totalDia') + $request->opciones());
    }

    // Formulario para registrar el cobro de un pedido entregado
    public function create(Request $request)
    {
        $pedidoId = $request->input('pedido_id');
        $pedido = null;

        if ($pedidoId) {
            $pedido = Pedido::with(['mesa', 'detalles.producto', 'promocionesAplicadas.promocion'])
                ->where('estado', 'entregado')
                ->whereDoesntHave('venta')
                ->find($pedidoId);

            if (!$pedido) {
                return redirect()->route('pedidos.index')
                    ->with('error', 'El pedido no existe, no está entregado, o ya tiene una venta registrada.');
            }
        }

        // Pedidos entregados sin venta (para selección rápida)
        $pedidosSinVenta = Pedido::with('mesa')
            ->where('estado', 'entregado')
            ->whereDoesntHave('venta')
            ->orderByDesc('created_at')
            ->get();

        $metodosPago = MetodoPago::where('activo', true)->orderBy('nombre')->get();

        return view('ventas.create', compact('pedido', 'pedidosSinVenta', 'metodosPago'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pedido_id'       => 'required|integer|exists:pedidos,id',
            'metodo_pago_id'  => ['required', 'integer', Rule::exists('metodos_pago', 'id')->where('activo', true)],
        ], [
            'pedido_id.required'      => 'Debes seleccionar un pedido.',
            'pedido_id.exists'        => 'El pedido seleccionado no existe.',
            'metodo_pago_id.required' => 'Debes seleccionar un método de pago.',
            'metodo_pago_id.exists'   => 'Selecciona un método de pago activo.',
        ]);

        DB::transaction(function () use ($request) {
            $pedido = Pedido::lockForUpdate()
                ->where('estado', 'entregado')
                ->whereDoesntHave('venta')
                ->findOrFail($request->pedido_id);

            Venta::create([
                'pedido_id'      => $pedido->id,
                'user_id'        => auth()->id(),
                'metodo_pago_id' => $request->metodo_pago_id,
                'total'          => $pedido->total,
                'fecha_venta'    => today(),
            ]);

            // Liberar la mesa
            $pedido->mesa->update(['estado' => 'disponible']);
        });

        return redirect()->route('ventas.index')
            ->with('success', 'Venta registrada correctamente. Mesa liberada.');
    }

    public function show(Venta $venta)
    {
        $venta->load([
            'pedido.mesa',
            'pedido.user',
            'pedido.detalles.producto',
            'pedido.detalles.salsas',
            'pedido.promocionesAplicadas.promocion',
            'user',
            'metodoPago',
        ]);

        return view('ventas.show', compact('venta'));
    }
}
