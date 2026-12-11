<?php

namespace App\Http\Controllers;

use App\Http\Requests\HistorialRequest;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Salsa;
use App\Services\InventarioPedido;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    public function index(HistorialRequest $request)
    {
        $filtros = $request->validated();

        $pedidos = Pedido::with(['mesa', 'user'])
            ->withExists('venta')
            ->filtrarPorAtencion($filtros)
            ->when($filtros['desde'] ?? null, fn ($q, $desde) => $q->where('created_at', '>=', $desde))
            ->when($filtros['hasta'] ?? null, fn ($q, $hasta) => $q->where('created_at', '<', Carbon::parse($hasta)->addDay()->toDateString()))
            ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado))
            ->when($filtros['buscar'] ?? null, fn ($q, $buscar) => $q->whereHas('mesa', fn ($q) =>
                $q->whereRaw('CAST(numero AS TEXT) LIKE ?', ["%{$buscar}%"])
            ))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('pedidos.index', compact('pedidos', 'filtros') + $request->opciones());
    }

    public function create()
    {
        $mesas = Mesa::where('estado', 'disponible')->orderBy('numero')->get();

        $productos = Producto::where('disponible', true)
            ->with(['categoria', 'recetas.ingrediente', 'salsas' => fn ($q) => $q->where('activa', true)])
            ->orderBy('nombre')
            ->get()
            ->groupBy('categoria.nombre');

        $salsas = Salsa::where('activa', true)->orderBy('nivel_picante')->get();
        $promocionesVigentes = Promocion::vigentes()->with('productos')->get();

        return view('pedidos.create', compact('mesas', 'productos', 'salsas', 'promocionesVigentes'));
    }

    public function store(Request $request, InventarioPedido $inventario)
    {
        $request->validate([
            'mesa_id'               => 'required|integer|exists:mesas,id',
            'observaciones'         => 'nullable|string|max:500',
            'items'                 => 'required|array|min:1',
            'items.*.producto_id'   => 'required|integer|exists:productos,id',
            'items.*.cantidad'      => 'required|integer|min:1|max:50',
            'items.*.salsas'        => 'nullable|array',
            'items.*.salsas.*'      => 'integer|exists:salsas,id',
            'items.*.observaciones' => 'nullable|string|max:255',
            'promocion_id'          => 'nullable|integer|exists:promociones,id',
        ], [
            'mesa_id.required'             => 'Debes seleccionar una mesa.',
            'mesa_id.exists'               => 'La mesa seleccionada no existe.',
            'items.required'               => 'El pedido debe tener al menos un producto.',
            'items.min'                    => 'El pedido debe tener al menos un producto.',
            'items.*.producto_id.required' => 'Cada línea debe tener un producto.',
            'items.*.cantidad.required'    => 'La cantidad es obligatoria.',
            'items.*.cantidad.min'         => 'La cantidad mínima es 1.',
        ]);

        DB::transaction(function () use ($request, $inventario) {
            $mesa = Mesa::lockForUpdate()->findOrFail($request->mesa_id);

            if (!$mesa->estaDisponible()) {
                throw ValidationException::withMessages([
                    'mesa_id' => "La Mesa {$mesa->numero} ya está ocupada o reservada.",
                ]);
            }

            // 1. Crear pedido
            $pedido = Pedido::create([
                'mesa_id'       => $mesa->id,
                'user_id'       => auth()->id(),
                'estado'        => 'pendiente',
                'observaciones' => $request->observaciones,
                'subtotal'      => 0,
                'total'         => 0,
            ]);

            // 2. Crear detalles — precio fijado en el momento del pedido
            foreach ($request->items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);

                if (!$producto->disponible) {
                    throw ValidationException::withMessages([
                        'items' => "El producto '{$producto->nombre}' ya no está disponible.",
                    ]);
                }

                $subtotalLinea = $producto->precio * $item['cantidad'];

                $detalle = DetallePedido::create([
                    'pedido_id'       => $pedido->id,
                    'producto_id'     => $producto->id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal'        => $subtotalLinea,
                    'observaciones'   => $item['observaciones'] ?? null,
                ]);

                // 2a. Salsas del detalle
                if (!empty($item['salsas'])) {
                    $detalle->salsas()->sync($item['salsas']);
                }
            }

            $pedido->recalcularTotales($this->promocionSeleccionada($request));

            $inventario->actualizar($pedido, auth()->id());

            $mesa->update(['estado' => 'ocupada']);
        }, 3);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido registrado correctamente. Mesa marcada como ocupada.');
    }

    public function show(Pedido $pedido)
    {
        $pedido->load([
            'mesa', 'user',
            'detalles.producto.categoria',
            'detalles.salsas',
            'promocionesAplicadas.promocion',
            'venta.metodoPago',
        ]);

        return view('pedidos.show', compact('pedido'));
    }

    // Cambiar estado (mesero o admin)
    public function cambiarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => 'required|in:' . implode(',', Pedido::ESTADOS),
        ]);

        $usuario = auth()->user();
        $nuevoEstado = $request->estado;

        // Reglas de transición: solo admin puede saltar estados
        $transicionesPermitidas = [
            'pendiente'      => ['en_preparacion'],
            'en_preparacion' => ['listo'],
            'listo'          => ['entregado'],
            'entregado'      => [],
        ];

        if (!$usuario->esAdmin()) {
            $permitidos = $transicionesPermitidas[$pedido->estado] ?? [];
            if (!in_array($nuevoEstado, $permitidos)) {
                return back()->with('error', 'Transición de estado no permitida.');
            }
        }

        $pedido->update(['estado' => $nuevoEstado]);

        return back()->with('success', "Estado del pedido actualizado a: {$pedido->estadoEtiqueta()}.");
    }

    public function edit(Pedido $pedido, InventarioPedido $inventario)
    {
        // Solo se pueden editar pedidos pendientes
        if ($pedido->estado !== 'pendiente') {
            return redirect()->route('pedidos.show', $pedido)
                ->with('error', 'Solo se pueden editar pedidos en estado Pendiente.');
        }

        $productos = Producto::where('disponible', true)
            ->with(['categoria', 'recetas.ingrediente', 'salsas' => fn ($q) => $q->where('activa', true)])
            ->orderBy('nombre')->get()->groupBy('categoria.nombre');

        $salsas = Salsa::where('activa', true)->orderBy('nivel_picante')->get();
        $promocionesVigentes = Promocion::vigentes()->with('productos')->get();
        $pedido->load('detalles.producto.recetas.ingrediente', 'detalles.salsas', 'promocionesAplicadas.promocion');
        $consumoRegistrado = $inventario->consumoRegistrado($pedido);

        return view('pedidos.edit', compact('pedido', 'productos', 'salsas', 'promocionesVigentes', 'consumoRegistrado'));
    }

    public function update(Request $request, Pedido $pedido, InventarioPedido $inventario)
    {
        if ($pedido->estado !== 'pendiente') {
            return redirect()->route('pedidos.show', $pedido)
                ->with('error', 'Solo se pueden editar pedidos en estado Pendiente.');
        }

        $request->validate([
            'observaciones'         => 'nullable|string|max:500',
            'items'                 => 'required|array|min:1',
            'items.*.producto_id'   => 'required|integer|exists:productos,id',
            'items.*.cantidad'      => 'required|integer|min:1|max:50',
            'items.*.salsas'        => 'nullable|array',
            'items.*.salsas.*'      => 'integer|exists:salsas,id',
            'items.*.observaciones' => 'nullable|string|max:255',
            'promocion_id'          => 'nullable|integer|exists:promociones,id',
        ]);

        DB::transaction(function () use ($request, $pedido, $inventario) {
            $pedido = Pedido::lockForUpdate()->findOrFail($pedido->id);

            if ($pedido->estado !== 'pendiente') {
                throw ValidationException::withMessages([
                    'estado' => 'Solo se pueden editar pedidos en estado Pendiente.',
                ]);
            }

            // Eliminar detalles anteriores (cascadeOnDelete en la tabla pivote de salsas)
            $pedido->detalles()->delete();
            $pedido->promocionesAplicadas()->delete();

            foreach ($request->items as $item) {
                $producto = Producto::findOrFail($item['producto_id']);
                $subtotalLinea = $producto->precio * $item['cantidad'];

                $detalle = DetallePedido::create([
                    'pedido_id'       => $pedido->id,
                    'producto_id'     => $producto->id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal'        => $subtotalLinea,
                    'observaciones'   => $item['observaciones'] ?? null,
                ]);

                if (!empty($item['salsas'])) {
                    $detalle->salsas()->sync($item['salsas']);
                }
            }

            $pedido->update(['observaciones' => $request->observaciones]);
            $pedido->recalcularTotales($this->promocionSeleccionada($request));
            $inventario->actualizar($pedido, auth()->id());
        }, 3);

        return redirect()->route('pedidos.show', $pedido)
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy(Pedido $pedido, InventarioPedido $inventario)
    {
        DB::transaction(function () use ($pedido, $inventario) {
            $pedido = Pedido::lockForUpdate()->findOrFail($pedido->id);

            if ($pedido->tienePago()) {
                throw ValidationException::withMessages([
                    'pedido' => 'No se puede eliminar un pedido que ya tiene venta registrada.',
                ]);
            }

            if ($pedido->estado === 'pendiente') {
                $inventario->devolver($pedido, auth()->id());
            }

            $mesa = Mesa::lockForUpdate()->findOrFail($pedido->mesa_id);
            $otroPedidoSinCobrar = Pedido::where('mesa_id', $mesa->id)
                ->where('id', '!=', $pedido->id)
                ->whereDoesntHave('venta')
                ->exists();

            if ($mesa->estado === 'ocupada' && !$otroPedidoSinCobrar) {
                $mesa->update(['estado' => 'disponible']);
            }

            $pedido->delete();
        }, 3);

        return redirect()->route('pedidos.index')
            ->with('success', 'Pedido eliminado correctamente.');
    }

    private function promocionSeleccionada(Request $request): ?Promocion
    {
        if (!$request->filled('promocion_id')) {
            return null;
        }

        $promocion = Promocion::vigentes()->sharedLock()->find($request->promocion_id);

        if (!$promocion) {
            throw ValidationException::withMessages([
                'promocion_id' => 'La promoción seleccionada ya no está vigente.',
            ]);
        }

        return $promocion->load('productos');
    }
}
