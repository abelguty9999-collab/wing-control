@extends('layouts.app')
@section('title', 'Ventas | Wing Control')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Historial de ventas</h2>
        <p class="text-muted mb-0">Consulta las ventas por fecha de cobro.</p>
    </div>
    <a href="{{ route('ventas.create') }}" class="btn btn-wing">
        <i class="bi bi-cash-coin"></i> Registrar cobro
    </a>
</div>

{{-- Total del día --}}
<div class="card mb-4" style="border-left:4px solid #ff781f;">
    <div class="card-body d-flex align-items-center gap-3">
        <i class="bi bi-cash-stack fs-1 text-warning"></i>
        <div>
            <div class="text-muted small">Total recaudado hoy</div>
            <div class="fw-bold fs-3" style="color:#ff781f;">${{ number_format($totalDia, 2) }} MXN</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        @include('historial.filtros', ['ruta' => 'ventas.index'])

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mesa</th>
                        <th>Mesero</th>
                        <th>Método de pago</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventas as $venta)
                        <tr>
                            <td class="text-muted small">{{ $venta->id }}</td>
                            <td>Mesa {{ $venta->pedido->mesa->numero ?? '—' }}</td>
                            <td>{{ $venta->pedido->user->name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $venta->metodoPago->nombre }}</span>
                            </td>
                            <td class="fw-bold" style="color:#ff781f;">${{ number_format($venta->total, 2) }}</td>
                            <td class="small text-muted">{{ $venta->fecha_venta->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <a href="{{ route('ventas.show', $venta) }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron ventas en este período.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $ventas->links() }}</div>

    </div>
</div>
@endsection
