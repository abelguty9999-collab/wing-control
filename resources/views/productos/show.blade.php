@extends('layouts.app')

@section('title', 'Detalles del producto | Wing Control')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Detalles del producto</h2>
        <small class="text-muted">Información completa del producto seleccionado.</small>
    </div>
</div>

<div class="card">

    <div class="card-body p-4">

        <div class="row">

            <div class="col-md-8">

                <h3 class="fw-bold mb-1">{{ $producto->nombre }}</h3>

                <span class="badge bg-secondary mb-3">
                    {{ $producto->categoria->nombre ?? '—' }}
                </span>

                <p class="text-muted">
                    {{ $producto->descripcion ?? 'Sin descripción.' }}
                </p>

                <table class="table table-borderless" style="max-width: 400px;">
                    <tr>
                        <td class="text-muted" style="width:150px;">Precio:</td>
                        <td class="fw-bold fs-5">
                            ${{ number_format($producto->precio, 2) }} MXN
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Disponibilidad:</td>
                        <td>
                            @include('productos.disponibilidad')
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Categoría:</td>
                        <td>{{ $producto->categoria->nombre ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Registrado:</td>
                        <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Actualizado:</td>
                        <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>

            </div>

        </div>

        <hr>

        <div class="d-flex gap-2">

            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i>
                Editar
            </a>

            <form action="{{ route('productos.destroy', $producto) }}"
                  method="POST"
                  onsubmit="return confirm('¿Deseas eliminar el producto {{ addslashes($producto->nombre) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash"></i>
                    Eliminar
                </button>
            </form>

            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Regresar
            </a>

        </div>

    </div>

</div>

@endsection
