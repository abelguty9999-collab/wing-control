@extends('layouts.app')
@section('title', 'Promociones | Wing Control')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Promociones y combos</h2>
        <p class="text-muted mb-0">Administración de promociones especiales.</p>
    </div>
    <a href="{{ route('promociones.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i> Nueva promoción
    </a>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('promociones.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar promoción..." value="{{ $buscar }}">
            </div>
            <div class="col-md-2">
                <select name="vigente" class="form-select">
                    <option value="">Todas</option>
                    <option value="1" {{ $vigente === '1' ? 'selected' : '' }}>Vigentes</option>
                    <option value="0" {{ $vigente === '0' ? 'selected' : '' }}>No vigentes</option>
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Buscar</button>
                <a href="{{ route('promociones.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Descuento</th>
                        <th>Vigencia</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promociones as $promo)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $promo->nombre }}</div>
                                <small class="text-muted">{{ $promo->productos_count }} producto(s)</small>
                            </td>
                            <td>{{ $promo->tipoEtiqueta() }}</td>
                            <td class="fw-bold" style="color:#ff781f;">{{ $promo->valorFormateado() }}</td>
                            <td>
                                <small>
                                    {{ $promo->fecha_inicio->format('d/m/Y') }}
                                    — {{ $promo->fecha_fin->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                @if($promo->estaVigente())
                                    <span class="badge bg-success">Vigente</span>
                                @elseif(!$promo->activa)
                                    <span class="badge bg-secondary">Inactiva</span>
                                @elseif($promo->fecha_fin->lt(today()))
                                    <span class="badge bg-warning text-dark">Expirada</span>
                                @else
                                    <span class="badge bg-info">Próxima</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('promociones.show', $promo) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('promociones.edit', $promo) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i></a>
                                <form action="{{ route('promociones.destroy', $promo) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar la promoción {{ addslashes($promo->nombre) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron promociones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $promociones->links() }}</div>

    </div>
</div>
@endsection
