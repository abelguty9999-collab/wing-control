<?php

namespace App\Http\Controllers;

use App\Models\MetodoPago;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MetodoPagoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $metodos = MetodoPago::query()
            ->when($buscar, fn ($q) => $q->where('nombre', 'ilike', "%{$buscar}%"))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('metodos_pago.index', compact('metodos', 'buscar'));
    }

    public function create()
    {
        return view('metodos_pago.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:metodos_pago,nombre',
            'activo' => 'required|boolean',
        ], $this->mensajes());

        MetodoPago::create($datos);

        return redirect()->route('metodos-pago.index')
            ->with('success', 'Método de pago registrado correctamente.');
    }

    public function show(MetodoPago $metodosPago)
    {
        return view('metodos_pago.show', ['metodo' => $metodosPago]);
    }

    public function edit(MetodoPago $metodosPago)
    {
        return view('metodos_pago.edit', ['metodo' => $metodosPago]);
    }

    public function update(Request $request, MetodoPago $metodosPago)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100',
                         Rule::unique('metodos_pago', 'nombre')->ignore($metodosPago->id)],
            'activo' => 'required|boolean',
        ], $this->mensajes());

        $metodosPago->update($datos);

        return redirect()->route('metodos-pago.index')
            ->with('success', 'Método de pago actualizado correctamente.');
    }

    public function destroy(MetodoPago $metodosPago)
    {
        if ($metodosPago->ventas()->exists()) {
            return redirect()->route('metodos-pago.index')
                ->with('error', 'Este método tiene ventas registradas. Puedes desactivarlo desde Editar.');
        }

        $metodosPago->delete();

        return redirect()->route('metodos-pago.index')
            ->with('success', 'Método de pago eliminado correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'nombre.required' => 'El nombre del método de pago es obligatorio.',
            'nombre.max'      => 'El nombre no puede superar los 100 caracteres.',
            'nombre.unique'   => 'Ya existe un método de pago con ese nombre.',
            'activo.required' => 'Debes indicar si el método está activo.',
        ];
    }
}
