<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Producto;
use App\Models\Salsa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $buscar      = $request->input('buscar');
        $categoriaId = $request->input('categoria_id');

        $productos = Producto::with(['categoria', 'recetas.ingrediente'])
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'ilike', "%{$buscar}%")
                      ->orWhere('descripcion', 'ilike', "%{$buscar}%");
                });
            })
            ->when($categoriaId, function ($query, $categoriaId) {
                $query->where('categoria_id', $categoriaId);
            })
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        $categorias = Categoria::where('estado', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.index', compact('productos', 'buscar', 'categoriaId', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $ingredientes = Ingrediente::orderBy('nombre')->get();
        $salsas = Salsa::orderBy('nombre')->get();

        return view('productos.create', compact('categorias', 'ingredientes', 'salsas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|integer|exists:categorias,id',
            'nombre'       => 'required|string|max:150',
            'descripcion'  => 'nullable|string|max:1000',
            'precio'       => 'required|numeric|min:0.01|max:99999.99',
            'disponible'   => 'required|boolean',
        ], $this->mensajes());

        $receta = $this->validarReceta($request);
        $salsas = $this->validarSalsas($request);

        DB::transaction(function () use ($datos, $receta, $salsas) {
            $producto = Producto::create($datos);
            $this->guardarReceta($producto, $receta ?? []);
            $producto->salsas()->sync($salsas ?? []);
        });

        return redirect()->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function show(Producto $producto)
    {
        $producto->load('categoria', 'recetas.ingrediente');

        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('estado', true)
            ->orderBy('nombre')
            ->get();

        $producto->load('recetas', 'salsas');
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        $salsas = Salsa::orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias', 'ingredientes', 'salsas'));
    }

    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([
            'categoria_id' => 'required|integer|exists:categorias,id',
            'nombre'       => 'required|string|max:150',
            'descripcion'  => 'nullable|string|max:1000',
            'precio'       => 'required|numeric|min:0.01|max:99999.99',
            'disponible'   => 'required|boolean',
        ], $this->mensajes());

        $receta = $this->validarReceta($request);
        $salsas = $this->validarSalsas($request);

        DB::transaction(function () use ($producto, $datos, $receta, $salsas) {
            $producto = Producto::lockForUpdate()->findOrFail($producto->id);
            $producto->update($datos);

            if ($receta !== null) {
                $this->guardarReceta($producto, $receta);
            }
            if ($salsas !== null) {
                $producto->salsas()->sync($salsas);
            }
        });

        return redirect()->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        if ($producto->detallesPedido()->exists()) {
            return redirect()->route('productos.index')
                ->with('error', 'No se puede eliminar este producto porque tiene pedidos registrados.');
        }

        if ($producto->promociones()->exists()) {
            return redirect()->route('productos.index')
                ->with('error', 'Retira el producto de sus promociones antes de eliminarlo.');
        }

        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    private function validarReceta(Request $request): ?array
    {
        $datos = $request->validate([
            'receta' => 'sometimes|array',
            'receta.*' => 'nullable|numeric|decimal:0,3|min:0.001|max:9999999.999',
        ], [
            'receta.*.numeric' => 'Ingresa una cantidad válida para cada ingrediente de la receta.',
            'receta.*.decimal' => 'Usa hasta tres decimales en las cantidades de la receta.',
            'receta.*.min' => 'La cantidad mínima de un ingrediente es 0.001.',
            'receta.*.max' => 'La cantidad de un ingrediente supera el máximo permitido.',
        ]);

        return $datos['receta'] ?? null;
    }

    private function validarSalsas(Request $request): ?array
    {
        $datos = $request->validate([
            'configurar_salsas' => 'sometimes|boolean',
            'salsas' => 'sometimes|array',
            'salsas.*' => 'integer|distinct|exists:salsas,id',
        ], ['salsas.*.exists' => 'Selecciona una salsa registrada.']);

        return $datos['salsas'] ?? ($request->boolean('configurar_salsas') ? [] : null);
    }

    private function guardarReceta(Producto $producto, array $receta): void
    {
        $cantidades = array_filter($receta, fn ($cantidad) => $cantidad !== null && $cantidad !== '');
        $filas = [];

        foreach ($cantidades as $ingredienteId => $cantidad) {
            if (!is_int($ingredienteId) || $ingredienteId < 1) {
                throw ValidationException::withMessages(['receta' => 'Selecciona ingredientes válidos.']);
            }

            $filas[] = ['ingrediente_id' => $ingredienteId, 'cantidad' => $cantidad];
        }

        if ($cantidades && Ingrediente::whereKey(array_keys($cantidades))->count() !== count($cantidades)) {
            throw ValidationException::withMessages(['receta' => 'Uno de los ingredientes ya no está disponible.']);
        }

        $producto->recetas()->delete();
        $producto->recetas()->createMany($filas);
    }

    // ─── Mensajes de validación en español ────────────────────────────────────

    private function mensajes(): array
    {
        return [
            'categoria_id.required' => 'Debes seleccionar una categoría.',
            'categoria_id.exists'   => 'La categoría seleccionada no existe.',
            'nombre.required'       => 'El nombre del producto es obligatorio.',
            'nombre.max'            => 'El nombre no puede superar los 150 caracteres.',
            'descripcion.max'       => 'La descripción no puede superar los 1000 caracteres.',
            'precio.required'       => 'El precio es obligatorio.',
            'precio.numeric'        => 'El precio debe ser un número.',
            'precio.min'            => 'El precio debe ser mayor a $0.00.',
            'precio.max'            => 'El precio no puede superar $99,999.99.',
            'disponible.required'   => 'Debes indicar la disponibilidad del producto.',
            'disponible.boolean'    => 'El valor de disponibilidad no es válido.',
        ];
    }
}
