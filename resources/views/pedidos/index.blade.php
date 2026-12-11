@extends('layouts.app')
@section('title', 'Pedidos | Wing Control')
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Historial de pedidos</h2>
        <p class="text-muted mb-0">Consulta los pedidos por fecha de registro.</p>
    </div>
    @if(auth()->user()->tieneRol('admin','mesero'))
        <a href="{{ route('pedidos.create') }}" class="btn btn-wing">
            <i class="bi bi-plus-circle"></i> Nuevo pedido
        </a>
    @endif
</div>

<div class="card">
    <div class="card-body">

        @include('historial.filtros', ['ruta' => 'pedidos.index'])

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mesa</th>
                        <th>Mesero</th>
                        <th>Estado</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidos as $pedido)
                        <tr>
                            <td class="text-muted small">{{ $pedido->id }}</td>
                            <td class="fw-semibold">Mesa {{ $pedido->mesa->numero }}</td>
                            <td>{{ $pedido->user->name }}</td>
                            <td>
                                <span class="badge bg-{{ $pedido->estadoBadge() }}">
                                    {{ $pedido->estadoEtiqueta() }}
                                </span>
                            </td>
                            <td class="fw-bold">${{ number_format($pedido->total, 2) }}</td>
                            <td class="text-muted small">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('pedidos.show', $pedido) }}" class="btn btn-info btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($pedido->estado === 'pendiente' && auth()->user()->tieneRol('admin','mesero'))
                                    <a href="{{ route('pedidos.edit', $pedido) }}" class="btn btn-warning btn-sm" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endif
                                @if($pedido->estado === 'entregado' && !$pedido->venta_exists && auth()->user()->tieneRol('admin','mesero'))
                                    <a href="{{ route('ventas.create', ['pedido_id' => $pedido->id]) }}"
                                       class="btn btn-success btn-sm" title="Registrar pago">
                                        <i class="bi bi-cash-coin"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron pedidos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $pedidos->links() }}</div>

    </div>
</div>
@endsection
