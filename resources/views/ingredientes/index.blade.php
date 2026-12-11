@extends('layouts.app')

@section('title', 'Ingredientes | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Ingredientes</h2>
        <p class="text-muted mb-0">Control de existencias y mínimos del inventario.</p>
    </div>
    <a href="{{ route('ingredientes.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i>
        Nuevo ingrediente
    </a>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('ingredientes.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar ingrediente..." value="{{ $buscar }}">
            </div>
            <div class="col-auto d-flex gap-2 align-items-center">
                <div class="form-check form-switch ms-2">
                    <input class="form-check-input" type="checkbox" name="stock_bajo" value="1"
                           id="stock_bajo" {{ $stockBajo ? 'checked' : '' }}
                           onchange="this.form.submit()">
                    <label class="form-check-label" for="stock_bajo">
                        Solo stock bajo
                    </label>
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('ingredientes.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ingrediente</th>
                        <th>Unidad</th>
                        <th>Disponible</th>
                        <th>Mínimo</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ingredientes as $ing)
                        @php $bajo = $ing->stockBajo(); @endphp
                        <tr class="{{ $bajo ? 'table-warning' : '' }}">
                            <td class="fw-semibold">{{ $ing->nombre }}</td>
                            <td><span class="badge bg-secondary">{{ $ing->unidad_medida }}</span></td>
                            <td class="fw-bold {{ $bajo ? 'text-danger' : '' }}">
                                {{ number_format($ing->cantidad_disponible, 3) }}
                            </td>
                            <td>{{ number_format($ing->existencia_minima, 3) }}</td>
                            <td>
                                @if($bajo)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-exclamation-triangle"></i> Stock bajo
                                    </span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('ingredientes.show', $ing) }}"
                                   class="btn btn-info btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('ingredientes.edit', $ing) }}"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('ingredientes.destroy', $ing) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar {{ addslashes($ing->nombre) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No se encontraron ingredientes.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $ingredientes->links() }}</div>

    </div>
</div>

@endsection
