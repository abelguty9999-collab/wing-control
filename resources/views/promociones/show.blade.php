@extends('layouts.app')
@section('title', 'Detalles de promoción | Wing Control')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('promociones.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div><h2 class="fw-bold mb-0">{{ $promocion->nombre }}</h2></div>
</div>
<div class="card">
    <div class="card-body p-4">

        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr><td class="text-muted" style="width:160px;">Tipo de promoción</td><td>{{ $promocion->tipoEtiqueta() }}</td></tr>
                    <tr><td class="text-muted">{{ $promocion->tipo_descuento === 'precio_fijo' ? 'Precio del combo' : 'Porcentaje de descuento' }}</td><td class="fw-bold fs-5" style="color:#ff781f;">{{ $promocion->valorFormateado() }}</td></tr>
                    <tr><td class="text-muted">Vigencia:</td><td>{{ $promocion->fecha_inicio->format('d/m/Y') }} — {{ $promocion->fecha_fin->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Estado:</td>
                        <td>
                            @if($promocion->estaVigente())
                                <span class="badge bg-success">Vigente</span>
                            @elseif(!$promocion->activa)
                                <span class="badge bg-secondary">Inactiva</span>
                            @elseif($promocion->fecha_fin->lt(today()))
                                <span class="badge bg-warning text-dark">Expirada</span>
                            @else
                                <span class="badge bg-info">Próxima</span>
                            @endif
                        </td>
                    </tr>
                </table>
                @if($promocion->descripcion)
                    <p class="text-muted">{{ $promocion->descripcion }}</p>
                @endif
            </div>
        </div>

        <h5 class="fw-bold mb-2">Productos incluidos</h5>
        @if($promocion->productos->count())
            <table class="table table-sm align-middle" style="max-width:500px;">
                <thead><tr><th>Producto</th><th>Categoría</th><th>Cantidad</th></tr></thead>
                <tbody>
                    @foreach($promocion->productos as $prod)
                        <tr>
                            <td>{{ $prod->nombre }}</td>
                            <td><span class="badge bg-secondary">{{ $prod->categoria->nombre ?? '—' }}</span></td>
                            <td>{{ $prod->pivot->cantidad }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Sin productos asignados.</p>
        @endif

        <hr>
        <div class="d-flex gap-2">
            <a href="{{ route('promociones.edit', $promocion) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i> Editar</a>
            <form action="{{ route('promociones.destroy', $promocion) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar esta promoción?')">
                @csrf @method('DELETE')
                <button class="btn btn-danger"><i class="bi bi-trash"></i> Eliminar</button>
            </form>
            <a href="{{ route('promociones.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Regresar</a>
        </div>

    </div>
</div>
@endsection
