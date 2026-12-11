@extends('layouts.app')
@section('title', 'Detalles del pedido | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Pedido #{{ $pedido->id }}</h2>
        <small class="text-muted">{{ $pedido->created_at->format('d/m/Y H:i') }}</small>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">

        {{-- Detalles del pedido --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Productos</h5>
                    <span class="badge bg-{{ $pedido->estadoBadge() }} fs-6">{{ $pedido->estadoEtiqueta() }}</span>
                </div>
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Salsas</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Precio</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedido->detalles as $det)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $det->producto->nombre }}</div>
                                    @if($det->observaciones)
                                        <small class="text-muted"><i class="bi bi-chat-left-text"></i> {{ $det->observaciones }}</small>
                                    @endif
                                </td>
                                <td>
                                    @forelse($det->salsas as $salsa)
                                        <span class="badge bg-secondary">{{ $salsa->nombre }}</span>
                                    @empty
                                        <span class="text-muted small">Sin salsa</span>
                                    @endforelse
                                </td>
                                <td class="text-center">{{ $det->cantidad }}</td>
                                <td class="text-end">${{ number_format($det->precio_unitario, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($det->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @foreach($pedido->promocionesAplicadas as $dp)
                            <tr class="text-success">
                                <td colspan="4" class="text-end">
                                    <i class="bi bi-tag"></i> {{ $dp->promocion->nombre }}
                                </td>
                                <td class="text-end fw-bold">{{ $pedido->ajustePromocionFormateado() }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Subtotal:</td>
                            <td class="text-end">${{ number_format($pedido->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end fw-bold fs-5">TOTAL:</td>
                            <td class="text-end fw-bold fs-5" style="color:#ff781f;">${{ number_format($pedido->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                @if($pedido->observaciones)
                    <div class="alert alert-secondary py-2 mb-0">
                        <i class="bi bi-chat-left-text me-2"></i>
                        <strong>Observaciones:</strong> {{ $pedido->observaciones }}
                    </div>
                @endif
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- Info mesa y mesero --}}
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Información</h6>
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted">Mesa:</td><td class="fw-semibold">Mesa {{ $pedido->mesa->numero }}</td></tr>
                    <tr><td class="text-muted">Mesero:</td><td>{{ $pedido->user->name }}</td></tr>
                    <tr><td class="text-muted">Estado:</td>
                        <td><span class="badge bg-{{ $pedido->estadoBadge() }}">{{ $pedido->estadoEtiqueta() }}</span></td>
                    </tr>
                    <tr><td class="text-muted">Total:</td>
                        <td class="fw-bold" style="color:#ff781f;">${{ number_format($pedido->total, 2) }}</td>
                    </tr>
                    @if($pedido->venta)
                        <tr><td class="text-muted">Pago:</td>
                            <td><span class="badge bg-success"><i class="bi bi-check-circle"></i> Cobrado</span></td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Acciones de estado --}}
        @if(!$pedido->estaCerrado())
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Cambiar estado</h6>

                @php
                    $siguientes = match($pedido->estado) {
                        'pendiente'      => ['en_preparacion' => 'En preparación'],
                        'en_preparacion' => ['listo' => 'Listo'],
                        'listo'          => ['entregado' => 'Entregado'],
                        default          => [],
                    };
                @endphp

                @foreach($siguientes as $valor => $etiqueta)
                    <form action="{{ route('pedidos.cambiarEstado', $pedido) }}" method="POST" class="mb-2">
                        @csrf @method('PATCH')
                        <input type="hidden" name="estado" value="{{ $valor }}">
                        <button class="btn btn-wing w-100">
                            <i class="bi bi-arrow-right-circle"></i> Marcar como {{ $etiqueta }}
                        </button>
                    </form>
                @endforeach

            </div>
        </div>
        @endif

        {{-- Botón cobrar --}}
        @if($pedido->estado === 'entregado' && !$pedido->tienePago())
            <a href="{{ route('ventas.create', ['pedido_id' => $pedido->id]) }}"
               class="btn btn-success w-100 mb-3">
                <i class="bi bi-cash-coin"></i> Registrar cobro
            </a>
        @endif

        <a href="{{ route('pedidos.index') }}" class="btn btn-secondary w-100">
            <i class="bi bi-arrow-left"></i> Regresar
        </a>

    </div>
</div>

@endsection
