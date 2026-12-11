@extends('layouts.app')

@section('title', 'Mesas | Wing Control')

@section('content')

@php($puedeAdministrarMesas = auth()->user()->esAdmin())

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Mesas</h2>
        <p class="text-muted mb-0">Control de mesas y su estado actual.</p>
    </div>
    @if($puedeAdministrarMesas)
        <a href="{{ route('mesas.create') }}" class="btn btn-wing">
            <i class="bi bi-plus-circle"></i>
            Nueva mesa
        </a>
    @endif
</div>

{{-- Resumen de estados --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center">
            <div class="card-body py-3">
                <div class="fs-1 fw-bold">{{ $resumen['total'] }}</div>
                <div class="text-muted small">Total de mesas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-success">
            <div class="card-body py-3">
                <div class="fs-1 fw-bold text-success">{{ $resumen['disponibles'] }}</div>
                <div class="text-muted small">Disponibles</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-danger">
            <div class="card-body py-3">
                <div class="fs-1 fw-bold text-danger">{{ $resumen['ocupadas'] }}</div>
                <div class="text-muted small">Ocupadas</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center border-warning">
            <div class="card-body py-3">
                <div class="fs-1 fw-bold text-warning">{{ $resumen['reservadas'] }}</div>
                <div class="text-muted small">Reservadas</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('mesas.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-3">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Número de mesa..." value="{{ $buscar }}">
            </div>
            <div class="col-md-2">
                <select name="estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="disponible" {{ $estado === 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="ocupada"    {{ $estado === 'ocupada'    ? 'selected' : '' }}>Ocupada</option>
                    <option value="reservada"  {{ $estado === 'reservada'  ? 'selected' : '' }}>Reservada</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Mesa</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        @if($puedeAdministrarMesas)
                            <th class="text-center">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($mesas as $mesa)
                        <tr>
                            <td class="fw-bold fs-5">
                                <i class="bi bi-grid-3x3-gap me-2 text-muted"></i>
                                Mesa {{ $mesa->numero }}
                            </td>
                            <td>
                                <i class="bi bi-people me-1 text-muted"></i>
                                {{ $mesa->capacidad }} personas
                            </td>
                            <td>
                                <span class="badge bg-{{ $mesa->badgeClase() }} fs-6">
                                    {{ ucfirst($mesa->estado) }}
                                </span>
                            </td>
                            @if($puedeAdministrarMesas)
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('mesas.show', $mesa) }}"
                                       class="btn btn-info btn-sm" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('mesas.edit', $mesa) }}"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('mesas.destroy', $mesa) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Deseas eliminar la Mesa {{ $mesa->numero }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Eliminar"
                                                {{ $mesa->estado === 'ocupada' ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $puedeAdministrarMesas ? 4 : 3 }}" class="text-center text-muted py-4">
                                No se encontraron mesas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $mesas->links() }}</div>

    </div>
</div>

@endsection
