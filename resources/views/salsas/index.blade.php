@extends('layouts.app')

@section('title', 'Salsas | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Salsas</h2>
        <p class="text-muted mb-0">Administración de salsas disponibles para alitas y boneless.</p>
    </div>
    <a href="{{ route('salsas.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i>
        Nueva salsa
    </a>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('salsas.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar salsa..." value="{{ $buscar }}">
            </div>
            <div class="col-md-3">
                <select name="nivel" class="form-select">
                    <option value="">Todos los niveles</option>
                    <option value="1" {{ $nivel == '1' ? 'selected' : '' }}>🌶 Suave</option>
                    <option value="2" {{ $nivel == '2' ? 'selected' : '' }}>🌶🌶 Medio</option>
                    <option value="3" {{ $nivel == '3' ? 'selected' : '' }}>🌶🌶🌶 Picante</option>
                    <option value="4" {{ $nivel == '4' ? 'selected' : '' }}>🌶🌶🌶🌶 Muy picante</option>
                    <option value="5" {{ $nivel == '5' ? 'selected' : '' }}>🌶🌶🌶🌶🌶 Extremo</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('salsas.index') }}" class="btn btn-outline-secondary">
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
                        <th>Nivel de picante</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salsas as $salsa)
                        <tr>
                            <td class="fw-semibold">{{ $salsa->nombre }}</td>
                            <td>{{ $salsa->descripcion ?? 'Sin descripción' }}</td>
                            <td>
                                @php
                                    $chiles = str_repeat('🌶', $salsa->nivel_picante);
                                    $etiqueta = $salsa->nivelEtiqueta();
                                @endphp
                                <span title="{{ $etiqueta }}">{{ $chiles }}</span>
                                <small class="text-muted ms-1">{{ $etiqueta }}</small>
                            </td>
                            <td>
                                @if($salsa->activa)
                                    <span class="badge bg-success">Activa</span>
                                @else
                                    <span class="badge bg-secondary">Inactiva</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('salsas.show', $salsa) }}"
                                   class="btn btn-info btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('salsas.edit', $salsa) }}"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('salsas.destroy', $salsa) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Deseas eliminar la salsa {{ addslashes($salsa->nombre) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No se encontraron salsas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $salsas->links() }}</div>

    </div>
</div>

@endsection
