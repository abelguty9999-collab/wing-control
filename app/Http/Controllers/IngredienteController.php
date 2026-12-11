<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IngredienteController extends Controller
{
    // Unidades de medida disponibles
    const UNIDADES = ['kg', 'g', 'L', 'mL', 'piezas'];

    public function index(Request $request)
    {
        $buscar   = $request->input('buscar');
        $stockBajo = $request->boolean('stock_bajo');

        $ingredientes = Ingrediente::query()
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('nombre', 'ilike', "%{$buscar}%")
                  ->orWhere('unidad_medida', 'ilike', "%{$buscar}%");
            }))
            ->when($stockBajo, fn ($q) => $q->whereRaw('cantidad_disponible <= existencia_minima'))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('ingredientes.index', compact('ingredientes', 'buscar', 'stockBajo'));
    }

    public function create()
    {
        $unidades = self::UNIDADES;
        return view('ingredientes.create', compact('unidades'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'              => 'required|string|max:150|unique:ingredientes,nombre',
            'unidad_medida'       => ['required', 'string', Rule::in(self::UNIDADES)],
            'cantidad_disponible' => 'required|numeric|min:0',
            'existencia_minima'   => 'required|numeric|min:0',
        ], $this->mensajes());

        Ingrediente::create($datos);

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente registrado correctamente.');
    }

    public function show(Ingrediente $ingrediente)
    {
        return view('ingredientes.show', compact('ingrediente'));
    }

    public function edit(Ingrediente $ingrediente)
    {
        $unidades = self::UNIDADES;
        return view('ingredientes.edit', compact('ingrediente', 'unidades'));
    }

    public function update(Request $request, Ingrediente $ingrediente)
    {
        $datos = $request->validate([
            'nombre'              => ['required', 'string', 'max:150',
                                      Rule::unique('ingredientes', 'nombre')->ignore($ingrediente->id)],
            'unidad_medida'       => ['required', 'string', Rule::in(self::UNIDADES)],
            'cantidad_disponible' => 'required|numeric|min:0',
            'existencia_minima'   => 'required|numeric|min:0',
        ], $this->mensajes());

        $ingrediente->update($datos);

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente actualizado correctamente.');
    }

    public function destroy(Ingrediente $ingrediente)
    {
        if ($ingrediente->recetas()->exists() || $ingrediente->movimientos()->exists()) {
            return redirect()->route('ingredientes.index')
                ->with('error', 'No se puede eliminar un ingrediente con recetas o movimientos de inventario.');
        }


        $ingrediente->delete();

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente eliminado correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'nombre.required'              => 'El nombre del ingrediente es obligatorio.',
            'nombre.max'                   => 'El nombre no puede superar los 150 caracteres.',
            'nombre.unique'                => 'Ya existe un ingrediente con ese nombre.',
            'unidad_medida.required'       => 'Debes seleccionar la unidad de medida.',
            'unidad_medida.in'             => 'La unidad de medida seleccionada no es válida.',
            'cantidad_disponible.required' => 'La cantidad disponible es obligatoria.',
            'cantidad_disponible.numeric'  => 'La cantidad disponible debe ser un número.',
            'cantidad_disponible.min'      => 'La cantidad no puede ser negativa.',
            'existencia_minima.required'   => 'La existencia mínima es obligatoria.',
            'existencia_minima.numeric'    => 'La existencia mínima debe ser un número.',
            'existencia_minima.min'        => 'La existencia mínima no puede ser negativa.',
        ];
    }
}
