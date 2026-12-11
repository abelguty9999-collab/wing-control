@extends('layouts.app')

@section('title', 'Métodos de pago | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Métodos de pago</h2>
        <p class="text-muted mb-0">Administración de los métodos de pago aceptados.</p>
    </div>
    <a href="{{ route('metodos-pago.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i>
        Nuevo método
    </a>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('metodos-pago.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar método de pago..." value="{{ $buscar }}">
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('metodos-pago.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metodos as $metodo)
                        <tr>
                            <td class="fw-semibold">
                                <i class="bi bi-credit-card me-2 text-muted"></i>
                                {{ $metodo->nombre }}
                            </td>
                            <td>
                                @if($metodo->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('metodos-pago.show', $metodo) }}"
                                   class="btn btn-info btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('metodos-pago.edit', $metodo) }}"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('metodos-pago.destroy', $metodo) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar el método {{ addslashes($metodo->nombre) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No se encontraron métodos de pago.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $metodos->links() }}</div>

    </div>
</div>

@endsection
