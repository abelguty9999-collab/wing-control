@extends('layouts.app')
@section('title', 'Movimientos de ingredientes | Wing Control')
@section('content')

@include('inventario.encabezado')

<div class="card">
    <div class="card-body">

        <h3 class="h5 fw-bold mb-3">Movimientos de ingredientes</h3>
        <form action="{{ route('inventario.movimientos') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-3">
                <select name="ingrediente_id" class="form-select">
                    <option value="">Todos los ingredientes</option>
                    @foreach($ingredientes as $ing)
                        <option value="{{ $ing->id }}" {{ $ingrediente == $ing->id ? 'selected' : '' }}>
                            {{ $ing->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="tipo" class="form-select">
                    <option value="">Tipo</option>
                    <option value="entrada" {{ $tipo === 'entrada' ? 'selected' : '' }}>Entrada</option>
                    <option value="salida"  {{ $tipo === 'salida'  ? 'selected' : '' }}>Salida</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="desde" class="form-control" value="{{ $desde }}" placeholder="Desde">
            </div>
            <div class="col-md-2">
                <input type="date" name="hasta" class="form-control" value="{{ $hasta }}" placeholder="Hasta">
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Filtrar</button>
                <a href="{{ route('inventario.movimientos') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Ingrediente</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Motivo</th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                        <tr>
                            <td class="fw-semibold">{{ $mov->ingrediente->nombre }}</td>
                            <td>
                                @if($mov->tipo === 'entrada')
                                    <span class="badge bg-success"><i class="bi bi-arrow-down-circle"></i> Entrada</span>
                                @else
                                    <span class="badge bg-danger"><i class="bi bi-arrow-up-circle"></i> Salida</span>
                                @endif
                            </td>
                            <td class="fw-bold">
                                {{ number_format($mov->cantidad, 3) }}
                                {{ $mov->ingrediente->unidad_medida }}
                            </td>
                            <td class="text-muted">{{ $mov->motivo ?? '—' }}</td>
                            <td>{{ $mov->user->name }}</td>
                            <td class="small text-muted">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron movimientos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $movimientos->links() }}</div>

    </div>
</div>
@endsection
