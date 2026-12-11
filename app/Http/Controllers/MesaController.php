<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MesaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $estado = $request->input('estado');

        $mesas = Mesa::query()
            ->when($buscar, fn ($q) => $q->whereRaw('CAST(numero AS TEXT) LIKE ?', ["%{$buscar}%"]))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderBy('numero')
            ->paginate(12)
            ->withQueryString();

        // Resumen de estados para el panel rápido
        $resumen = [
            'total'       => Mesa::count(),
            'disponibles' => Mesa::where('estado', 'disponible')->count(),
            'ocupadas'    => Mesa::where('estado', 'ocupada')->count(),
            'reservadas'  => Mesa::where('estado', 'reservada')->count(),
        ];

        return view('mesas.index', compact('mesas', 'buscar', 'estado', 'resumen'));
    }

    public function create()
    {
        return view('mesas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'numero'    => 'required|integer|min:1|max:999|unique:mesas,numero',
            'capacidad' => 'required|integer|min:1|max:20',
            'estado'    => ['required', Rule::in(Mesa::ESTADOS)],
        ], $this->mensajes());

        Mesa::create($datos);

        return redirect()->route('mesas.index')
            ->with('success', "Mesa {$datos['numero']} registrada correctamente.");
    }

    public function show(Mesa $mesa)
    {
        return view('mesas.show', compact('mesa'));
    }

    public function edit(Mesa $mesa)
    {
        return view('mesas.edit', compact('mesa'));
    }

    public function update(Request $request, Mesa $mesa)
    {
        $datos = $request->validate([
            'numero'    => ['required', 'integer', 'min:1', 'max:999',
                            Rule::unique('mesas', 'numero')->ignore($mesa->id)],
            'capacidad' => 'required|integer|min:1|max:20',
            'estado'    => ['required', Rule::in(Mesa::ESTADOS)],
        ], $this->mensajes());

        $mesa->update($datos);

        return redirect()->route('mesas.index')
            ->with('success', "Mesa {$mesa->numero} actualizada correctamente.");
    }

    public function destroy(Mesa $mesa)
    {
        if ($mesa->estado === 'ocupada') {
            return redirect()->route('mesas.index')
                ->with('error', "No se puede eliminar la mesa {$mesa->numero} porque está ocupada.");
        }

        if ($mesa->pedidos()->exists()) {
            return redirect()->route('mesas.index')
                ->with('error', 'No se puede eliminar una mesa que tiene pedidos en el historial.');
        }

        $numero = $mesa->numero;
        $mesa->delete();

        return redirect()->route('mesas.index')
            ->with('success', "Mesa {$numero} eliminada correctamente.");
    }

    private function mensajes(): array
    {
        return [
            'numero.required'    => 'El número de mesa es obligatorio.',
            'numero.integer'     => 'El número de mesa debe ser entero.',
            'numero.min'         => 'El número mínimo de mesa es 1.',
            'numero.max'         => 'El número máximo de mesa es 999.',
            'numero.unique'      => 'Ya existe una mesa con ese número.',
            'capacidad.required' => 'La capacidad es obligatoria.',
            'capacidad.integer'  => 'La capacidad debe ser un número entero.',
            'capacidad.min'      => 'La capacidad mínima es 1 persona.',
            'capacidad.max'      => 'La capacidad máxima es 20 personas.',
            'estado.required'    => 'Debes seleccionar un estado.',
            'estado.in'          => 'El estado seleccionado no es válido.',
        ];
    }
}
