<?php

namespace App\Http\Controllers;

use App\Models\Promocion;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class PromocionController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $vigente = $request->input('vigente');

        $promociones = Promocion::withCount('productos')
            ->when($buscar, fn ($q) => $q->where('nombre', 'ilike', "%{$buscar}%"))
            ->when($vigente === '1', fn ($q) => $q->vigentes())
            ->when($vigente === '0', fn ($q) => $q->where(function ($q) {
                $q->where('activa', false)
                  ->orWhereDate('fecha_fin', '<', today())
                  ->orWhereDate('fecha_inicio', '>', today());
            }))
            ->orderByDesc('fecha_inicio')
            ->paginate(10)
            ->withQueryString();

        return view('promociones.index', compact('promociones', 'buscar', 'vigente'));
    }

    public function create()
    {
        $productos = Producto::where('disponible', true)
            ->with('categoria')
            ->orderBy('nombre')
            ->get();

        return view('promociones.create', compact('productos'));
    }

    public function store(Request $request)
    {
        $this->guardar($request, new Promocion());

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción registrada correctamente.');
    }

    public function show(Promocion $promocion)
    {
        $promocion->load('productos.categoria');
        return view('promociones.show', compact('promocion'));
    }

    public function edit(Promocion $promocion)
    {
        $promocion->load('productos');
        $productos = Producto::where('disponible', true)
            ->with('categoria')
            ->orderBy('nombre')
            ->get();

        return view('promociones.edit', compact('promocion', 'productos'));
    }

    public function update(Request $request, Promocion $promocion)
    {
        $this->guardar($request, $promocion);

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción actualizada correctamente.');
    }

    private function guardar(Request $request, Promocion $promocion): void
    {
        $datos = $request->validate([
            'nombre'          => 'required|string|max:150',
            'descripcion'     => 'nullable|string|max:1000',
            'tipo_descuento'  => 'required|in:precio_fijo,porcentaje',
            'valor_descuento' => ['required', 'numeric', 'decimal:0,2', 'min:0.01',
                $request->input('tipo_descuento') === 'porcentaje' ? 'max:100' : 'max:99999999.99'],
            'fecha_inicio'    => 'required|date',
            'fecha_fin'       => 'required|date|after_or_equal:fecha_inicio',
            'activa'          => 'required|boolean',
            'productos'       => ['required_if:tipo_descuento,precio_fijo', 'nullable', 'array', 'min:1'],
            'productos.*'     => 'integer|distinct|exists:productos,id',
            'cantidades'      => 'nullable|array',
            'cantidades.*'    => 'integer|between:1,99',
        ], $this->mensajes());

        $sync = [];
        foreach ($datos['productos'] ?? [] as $productoId) {
            $sync[$productoId] = ['cantidad' => $datos['cantidades'][$productoId] ?? 1];
        }
        DB::transaction(function () use ($promocion, $datos, $sync) {
            if ($promocion->exists) {
                $promocion = Promocion::lockForUpdate()->findOrFail($promocion->id);
            }

            $promocion->fill(Arr::except($datos, ['productos', 'cantidades']));
            $promocion->save();
            $promocion->productos()->sync($sync);
        });
    }

    public function destroy(Promocion $promocion)
    {
        $eliminada = DB::transaction(function () use ($promocion) {
            $promocion = Promocion::lockForUpdate()->findOrFail($promocion->id);

            return !$promocion->detallesPedido()->exists() && $promocion->delete();
        });

        if (!$eliminada) {
            return redirect()->route('promociones.index')
                ->with('error', 'No se puede eliminar esta promoción porque ya fue aplicada en pedidos.');
        }

        return redirect()->route('promociones.index')
            ->with('success', 'Promoción eliminada correctamente.');
    }

    private function mensajes(): array
    {
        return [
            'nombre.required'               => 'El nombre de la promoción es obligatorio.',
            'nombre.max'                    => 'El nombre no puede superar los 150 caracteres.',
            'tipo_descuento.required'       => 'Selecciona el tipo de promoción.',
            'tipo_descuento.in'             => 'Selecciona un tipo de promoción válido.',
            'valor_descuento.required'      => 'Ingresa el precio del combo o el porcentaje de descuento.',
            'valor_descuento.numeric'       => 'El valor debe ser un número.',
            'valor_descuento.min'           => 'El precio o porcentaje debe ser mayor a cero.',
            'valor_descuento.max'           => 'El porcentaje no puede superar 100% y el precio fijo no puede superar $99,999,999.99.',
            'valor_descuento.decimal'       => 'Usa hasta dos decimales en el precio o porcentaje.',
            'fecha_inicio.required'         => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date'             => 'La fecha de inicio no es válida.',
            'fecha_fin.required'            => 'La fecha de fin es obligatoria.',
            'fecha_fin.date'                => 'La fecha de fin no es válida.',
            'fecha_fin.after_or_equal'      => 'La fecha de fin debe ser igual o posterior a la de inicio.',
            'activa.required'               => 'Debes indicar si la promoción está activa.',
            'productos.*.exists'            => 'Uno o más productos seleccionados no existen.',
            'productos.required_if'        => 'Selecciona al menos un producto para el combo de precio fijo.',
            'cantidades.*.between'         => 'Indica entre 1 y 99 unidades por producto.',
        ];
    }
}
