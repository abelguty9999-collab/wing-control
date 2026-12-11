@extends('layouts.app')
@section('title', 'Detalles de mesa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Mesa {{ $mesa->numero }}</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:70px;height:70px;background:#181818;">
                <span class="text-white fw-bold fs-3">{{ $mesa->numero }}</span>
            </div>
            <div>
                <h3 class="mb-0 fw-bold">Mesa {{ $mesa->numero }}</h3>
                <span class="badge bg-{{ $mesa->badgeClase() }} fs-6 mt-1">
                    {{ ucfirst($mesa->estado) }}
                </span>
            </div>
        </div>

        <table class="table table-borderless" style="max-width: 400px;">
            <tr>
                <td class="text-muted" style="width:150px;">Capacidad:</td>
                <td class="fw-semibold">{{ $mesa->capacidad }} personas</td>
            </tr>
            <tr>
                <td class="text-muted">Estado actual:</td>
                <td>
                    <span class="badge bg-{{ $mesa->badgeClase() }}">
                        {{ ucfirst($mesa->estado) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="text-muted">Registrada:</td>
                <td>{{ $mesa->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <div class="d-flex gap-2">
            <a href="{{ route('mesas.edit', $mesa) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <form action="{{ route('mesas.destroy', $mesa) }}" method="POST"
                  onsubmit="return confirm('¿Deseas eliminar la Mesa {{ $mesa->numero }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger" {{ $mesa->estado === 'ocupada' ? 'disabled' : '' }}>
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </form>
            <a href="{{ route('mesas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>

    </div>
</div>

@endsection
