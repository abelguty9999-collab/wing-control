@extends('layouts.app')
@section('title', 'Detalles de salsa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('salsas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Detalles de la salsa</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        <h3 class="fw-bold mb-1">{{ $salsa->nombre }}</h3>

        <p class="text-muted">{{ $salsa->descripcion ?? 'Sin descripción.' }}</p>

        <table class="table table-borderless" style="max-width: 400px;">
            <tr>
                <td class="text-muted" style="width:160px;">Nivel de picante:</td>
                <td>
                    {{ str_repeat('🌶', $salsa->nivel_picante) }}
                    <span class="ms-1">{{ $salsa->nivelEtiqueta() }}</span>
                </td>
            </tr>
            <tr>
                <td class="text-muted">Estado:</td>
                <td>
                    @if($salsa->activa)
                        <span class="badge bg-success">Activa</span>
                    @else
                        <span class="badge bg-secondary">Inactiva</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="text-muted">Registrada:</td>
                <td>{{ $salsa->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="text-muted">Actualizada:</td>
                <td>{{ $salsa->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <div class="d-flex gap-2">
            <a href="{{ route('salsas.edit', $salsa) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <form action="{{ route('salsas.destroy', $salsa) }}" method="POST"
                  onsubmit="return confirm('¿Deseas eliminar la salsa {{ addslashes($salsa->nombre) }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger"><i class="bi bi-trash"></i> Eliminar</button>
            </form>
            <a href="{{ route('salsas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>

    </div>
</div>

@endsection
