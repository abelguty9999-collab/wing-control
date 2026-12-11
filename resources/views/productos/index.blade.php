@extends('layouts.app')

@section('title', 'Productos | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

    <div>
        <h2 class="fw-bold">Productos</h2>
        <p class="text-muted mb-0">
            Administración del catálogo de productos del restaurante.
        </p>
    </div>

    <a href="{{ route('productos.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i>
        Nuevo producto
    </a>

</div>

<div class="card">

    <div class="card-body">

        {{-- Formulario de búsqueda y filtros --}}
        <form action="{{ route('productos.index') }}" method="GET" class="row g-2 mb-4">

            <div class="col-md-4">
                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Buscar producto..."
                       value="{{ $buscar }}">
            </div>

            <div class="col-md-3">
                <select name="categoria_id" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id }}"
                            {{ (string) $categoriaId === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i>
                    Buscar
                </button>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Disponibilidad</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($productos as $producto)
                        <tr>

                            <td>
                                <div class="fw-semibold">{{ $producto->nombre }}</div>
                                @if($producto->descripcion)
                                    <small class="text-muted">
                                        {{ Str::limit($producto->descripcion, 60) }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $producto->categoria->nombre ?? '—' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                ${{ number_format($producto->precio, 2) }}
                            </td>

                            <td>
                                @include('productos.disponibilidad')
                            </td>

                            <td class="text-center text-nowrap">

                                <a href="{{ route('productos.show', $producto) }}"
                                   class="btn btn-info btn-sm"
                                   title="Ver detalles">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('productos.edit', $producto) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('productos.destroy', $producto) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar el producto {{ addslashes($producto->nombre) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No se encontraron productos.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $productos->links() }}
        </div>

    </div>

</div>

@endsection
