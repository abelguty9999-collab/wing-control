<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $filtrosAnteriores = $request->only('tipo', 'ingrediente_id', 'desde', 'hasta');
        if ($filtrosAnteriores !== []) {
            return redirect()->route('inventario.movimientos', $filtrosAnteriores);
        }

        $productos = Producto::with(['categoria', 'recetas.ingrediente'])
            ->orderBy('nombre')->orderBy('id')->paginate(25);

        return view('inventario.productos', compact('productos'));
    }

    public function movimientos(Request $request)
    {
        $tipo         = $request->input('tipo');
        $ingrediente  = $request->input('ingrediente_id');
        $desde        = $request->input('desde');
        $hasta        = $request->input('hasta');

        $movimientos = MovimientoInventario::with(['ingrediente', 'user'])
            ->when($tipo, fn ($q) => $q->where('tipo', $tipo))
            ->when($ingrediente, fn ($q) => $q->where('ingrediente_id', $ingrediente))
            ->when($desde, fn ($q) => $q->whereDate('created_at', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('created_at', '<=', $hasta))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $ingredientes = Ingrediente::orderBy('nombre')->get();

        return view('inventario.movimientos', compact('movimientos', 'ingredientes', 'tipo', 'ingrediente', 'desde', 'hasta'));
    }

    // Formulario de entrada manual
    public function crearEntrada()
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        return view('inventario.entrada', compact('ingredientes'));
    }

    // Registrar entrada manual
    public function registrarEntrada(Request $request)
    {
        $request->validate([
            'ingrediente_id' => 'required|integer|exists:ingredientes,id',
            'cantidad'       => 'required|numeric|decimal:0,3|min:0.001|max:9999999.999',
            'motivo'         => 'nullable|string|max:255',
        ], [
            'ingrediente_id.required' => 'Debes seleccionar un ingrediente.',
            'ingrediente_id.exists'   => 'El ingrediente seleccionado no existe.',
            'cantidad.required'       => 'La cantidad es obligatoria.',
            'cantidad.numeric'        => 'La cantidad debe ser un número.',
            'cantidad.min'            => 'La cantidad mínima es 0.001.',
        ]);

        DB::transaction(function () use ($request) {
            $ingrediente = Ingrediente::lockForUpdate()->findOrFail($request->ingrediente_id);

            if (round(($ingrediente->cantidad_disponible + $request->cantidad) * 1000) > 9999999999) {
                throw ValidationException::withMessages(['cantidad' => 'La entrada supera la existencia máxima permitida.']);
            }

            MovimientoInventario::create([
                'ingrediente_id' => $ingrediente->id,
                'tipo'           => 'entrada',
                'cantidad'       => $request->cantidad,
                'motivo'         => $request->motivo ?: 'Entrada manual',
                'pedido_id'      => null,
                'user_id'        => auth()->id(),
            ]);

            $ingrediente->increment('cantidad_disponible', $request->cantidad);
        });

        return redirect()->route('inventario.index')
            ->with('success', 'Entrada de inventario registrada correctamente.');
    }

    // Formulario de salida manual
    public function crearSalida()
    {
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        return view('inventario.salida', compact('ingredientes'));
    }

    // Registrar salida manual
    public function registrarSalida(Request $request)
    {
        $request->validate([
            'ingrediente_id' => 'required|integer|exists:ingredientes,id',
            'cantidad'       => 'required|numeric|decimal:0,3|min:0.001|max:9999999.999',
            'motivo'         => 'nullable|string|max:255',
        ], [
            'ingrediente_id.required' => 'Debes seleccionar un ingrediente.',
            'cantidad.required'       => 'La cantidad es obligatoria.',
            'cantidad.numeric'        => 'La cantidad debe ser un número.',
            'cantidad.min'            => 'La cantidad mínima es 0.001.',
        ]);

        DB::transaction(function () use ($request) {
            $ingrediente = Ingrediente::lockForUpdate()->findOrFail($request->ingrediente_id);

            if ($ingrediente->cantidad_disponible < $request->cantidad) {
                throw ValidationException::withMessages([
                    'cantidad' => "Existencia insuficiente. Disponible: {$ingrediente->cantidad_disponible} {$ingrediente->unidad_medida}.",
                ]);
            }

            MovimientoInventario::create([
                'ingrediente_id' => $ingrediente->id,
                'tipo'           => 'salida',
                'cantidad'       => $request->cantidad,
                'motivo'         => $request->motivo ?: 'Salida manual',
                'pedido_id'      => null,
                'user_id'        => auth()->id(),
            ]);

            $ingrediente->decrement('cantidad_disponible', $request->cantidad);
        });

        return redirect()->route('inventario.index')
            ->with('success', 'Salida de inventario registrada correctamente.');
    }
}
