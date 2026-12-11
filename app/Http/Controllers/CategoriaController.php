<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $categorias = Categoria::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'ilike', "%{$buscar}%")
                      ->orWhere('descripcion', 'ilike', "%{$buscar}%");
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('categorias.index', compact('categorias', 'buscar'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|boolean',
        ], $this->mensajesValidacion());

        Categoria::create($datos);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function show(Categoria $categoria)
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|boolean',
        ], $this->mensajesValidacion());

        $categoria->update($datos);

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->productos()->exists()) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar esta categoría porque tiene productos registrados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
    private function mensajesValidacion(): array
{
    return [
        'nombre.required' => 'El nombre de la categoría es obligatorio.',
        'nombre.string' => 'El nombre debe ser un texto.',
        'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
        'nombre.unique' => 'Esta categoría ya se encuentra registrada.',
        'descripcion.string' => 'La descripción debe ser un texto.',
        'descripcion.max' => 'La descripción no puede superar los 500 caracteres.',
        'estado.required' => 'Debes seleccionar un estado.',
        'estado.boolean' => 'El estado seleccionado no es válido.',
    ];
}
}