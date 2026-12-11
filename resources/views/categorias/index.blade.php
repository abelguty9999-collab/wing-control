@extends('layouts.app')

@section('title', 'Categorías | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

    <div>
        <h2 class="fw-bold">Categorías</h2>
        <p class="text-muted mb-0">
            Administración de las categorías del restaurante.
        </p>
    </div>

    <a href="{{ route('categorias.create') }}"
       class="btn btn-wing">

        <i class="bi bi-plus-circle"></i>
        Nueva categoría

    </a>

</div>

<div class="card">

    <div class="card-body">

        <form action="{{ route('categorias.index') }}"
              method="GET"
              class="row g-2 mb-4">

            <div class="col-md-6">

                <input type="text"
                       name="buscar"
                       class="form-control"
                       placeholder="Buscar categoría..."
                       value="{{ $buscar }}">

            </div>

            <div class="col-auto">

                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i>
                    Buscar
                </button>

                <a href="{{ route('categorias.index') }}"
                   class="btn btn-outline-secondary">

                    Limpiar

                </a>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($categorias as $categoria)

                        <tr>

                            <td class="fw-semibold">
                                {{ $categoria->nombre }}
                            </td>

                            <td>
                                {{ $categoria->descripcion ?? 'Sin descripción' }}
                            </td>

                            <td>

                                @if($categoria->estado)

                                    <span class="badge bg-success">
                                        Activa
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Inactiva
                                    </span>

                                @endif

                            </td>

                            <td class="text-center text-nowrap">

                                <a href="{{ route('categorias.show', $categoria) }}"
                                   class="btn btn-info btn-sm"
                                   title="Ver detalles">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a href="{{ route('categorias.edit', $categoria) }}"
                                   class="btn btn-warning btn-sm"
                                   title="Editar">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('categorias.destroy', $categoria) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar esta categoría?')">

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
                            <td colspan="4" class="text-center text-muted py-4">
                                No se encontraron categorías.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $categorias->links() }}
        </div>

    </div>

</div>

@endsection