@extends('layouts.app')
@section('title', 'Detalles del ingrediente | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('ingredientes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Detalles del ingrediente</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        <h3 class="fw-bold mb-1">{{ $ingrediente->nombre }}</h3>

        @if($ingrediente->stockBajo())
            <div class="alert alert-warning d-inline-flex align-items-center gap-2 mb-3">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Stock bajo — La existencia está por debajo del mínimo establecido.</span>
            </div>
        @endif

        <table class="table table-borderless" style="max-width: 450px;">
            <tr>
                <td class="text-muted" style="width:180px;">Unidad de medida:</td>
                <td class="fw-semibold">{{ $ingrediente->unidad_medida }}</td>
            </tr>
            <tr>
                <td class="text-muted">Cantidad disponible:</td>
                <td class="fw-bold {{ $ingrediente->stockBajo() ? 'text-danger' : 'text-success' }}">
                    {{ number_format($ingrediente->cantidad_disponible, 3) }} {{ $ingrediente->unidad_medida }}
                </td>
            </tr>
            <tr>
                <td class="text-muted">Existencia mínima:</td>
                <td>{{ number_format($ingrediente->existencia_minima, 3) }} {{ $ingrediente->unidad_medida }}</td>
            </tr>
            <tr>
                <td class="text-muted">Registrado:</td>
                <td>{{ $ingrediente->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <div class="d-flex gap-2">
            <a href="{{ route('ingredientes.edit', $ingrediente) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <form action="{{ route('ingredientes.destroy', $ingrediente) }}" method="POST"
                  onsubmit="return confirm('¿Deseas eliminar el ingrediente {{ addslashes($ingrediente->nombre) }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger"><i class="bi bi-trash"></i> Eliminar</button>
            </form>
            <a href="{{ route('ingredientes.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>

    </div>
</div>

@endsection
