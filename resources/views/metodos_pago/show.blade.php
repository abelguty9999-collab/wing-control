@extends('layouts.app')
@section('title', 'Detalles del método de pago | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('metodos-pago.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Método de pago</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        <h3 class="fw-bold mb-1">
            <i class="bi bi-credit-card me-2 text-muted"></i>
            {{ $metodo->nombre }}
        </h3>

        <table class="table table-borderless mt-3" style="max-width: 400px;">
            <tr>
                <td class="text-muted" style="width:150px;">Estado:</td>
                <td>
                    @if($metodo->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="text-muted">Registrado:</td>
                <td>{{ $metodo->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="text-muted">Actualizado:</td>
                <td>{{ $metodo->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <div class="d-flex gap-2">
            <a href="{{ route('metodos-pago.edit', $metodo) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <form action="{{ route('metodos-pago.destroy', $metodo) }}" method="POST"
                  onsubmit="return confirm('¿Deseas eliminar el método {{ addslashes($metodo->nombre) }}?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger"><i class="bi bi-trash"></i> Eliminar</button>
            </form>
            <a href="{{ route('metodos-pago.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>

    </div>
</div>

@endsection
