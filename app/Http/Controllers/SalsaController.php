<?php

namespace App\Http\Controllers;

use App\Models\Salsa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalsaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $nivel  = $request->input('nivel');

        $salsas = Salsa::query()
            ->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
                $q->where('nombre', 'ilike', "%{$buscar}%")
                  ->orWhere('descripcion', 'ilike', "%{$buscar}%");
            }))
            ->when($nivel, fn ($q) => $q->where('nivel_picante', $nivel))
            ->orderBy('nivel_picante')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('salsas.index', compact('salsas', 'buscar', 'nivel'));
    }

    public function create()
    {
        return view('salsas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'        => 'required|string|max:100|unique:salsas,nombre',
            'descripcion'   => 'nullable|string|max:500',
            'nivel_picante' => 'required|integer|min:1|max:5',
            'activa'        => 'required|boolean',
        ], $this->mensajes());

        Salsa::create($datos);

        return redirect()->route('salsas.index')
            ->with('success', 'Salsa registrada correctamente.');
    }

    public function show(Salsa $salsa)
    {
        return view('salsas.show', compact('salsa'));
    }

    public function edit(Salsa $salsa)
    {
        return view('salsas.edit', compact('salsa'));
    }

    public function update(Request $request, Salsa $salsa)
    {
        $datos = $request->validate([
            'nombre'        => ['required', 'string', 'max:100',
                                Rule::unique('salsas', 'nombre')->ignore($salsa->id)],
            'descripcion'   => 'nullable|string|max:500',
            'nivel_picante' => 'required|integer|min:1|max:5',
            'activa'        => 'required|boolean',
        ], $this->mensajes());

        $salsa->update($datos);

        return redirect()->route('salsas.index')
            ->with('success', 'Salsa actualizada correctamente.');
    }

    public function destroy(Salsa $salsa)
    {
        if ($salsa->detallesPedido()->exists()) {
            return redirect()->route('salsas.index')
                ->with('error', 'Esta salsa se usó en pedidos. Puedes desactivarla desde Editar.');
        }

        $salsa->delete();

        return redirect()->route('salsas.index')
            ->with('success', 'Salsa eliminada correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'nombre.required'        => 'El nombre de la salsa es obligatorio.',
            'nombre.max'             => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique'          => 'Ya existe una salsa con ese nombre.',
            'descripcion.max'        => 'La descripción no puede superar los 500 caracteres.',
            'nivel_picante.required' => 'Debes seleccionar el nivel de picante.',
            'nivel_picante.integer'  => 'El nivel de picante debe ser un número entero.',
            'nivel_picante.min'      => 'El nivel mínimo es 1 (Suave).',
            'nivel_picante.max'      => 'El nivel máximo es 5 (Extremo).',
            'activa.required'        => 'Debes indicar si la salsa está activa.',
        ];
    }
}
