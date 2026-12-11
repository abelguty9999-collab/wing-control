@extends('layouts.app')
@section('title', 'Detalle de venta | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Venta #{{ $venta->id }}</h2>
        <small class="text-muted">{{ $venta->fecha_venta->format('d/m/Y') }}</small>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Productos cobrados</h5>
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-end">Precio</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($venta->pedido->detalles as $det)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $det->producto->nombre }}</div>
                                    @if($det->salsas->count())
                                        <small class="text-muted">{{ $det->salsas->pluck('nombre')->join(', ') }}</small>
                                    @endif
                                </td>
                                <td class="text-center">{{ $det->cantidad }}</td>
                                <td class="text-end">${{ number_format($det->precio_unitario, 2) }}</td>
                                <td class="text-end fw-bold">${{ number_format($det->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @foreach($venta->pedido->promocionesAplicadas as $dp)
                            <tr class="text-success">
                                <td colspan="3" class="text-end"><i class="bi bi-tag"></i> {{ $dp->promocion->nombre }}</td>
                                <td class="text-end fw-bold">{{ $venta->pedido->ajustePromocionFormateado() }}</td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">TOTAL COBRADO:</td>
                            <td class="text-end fw-bold fs-5" style="color:#ff781f;">
                                ${{ number_format($venta->total, 2) }} MXN
                            </td>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Información del cobro</h6>
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted">Mesa:</td><td class="fw-semibold">Mesa {{ $venta->pedido->mesa->numero }}</td></tr>
                    <tr><td class="text-muted">Mesero:</td><td>{{ $venta->pedido->user->name }}</td></tr>
                    <tr><td class="text-muted">Registró el cobro:</td><td>{{ $venta->user->name }}</td></tr>
                    <tr><td class="text-muted">Método de pago:</td>
                        <td><span class="badge bg-secondary">{{ $venta->metodoPago->nombre }}</span></td>
                    </tr>
                    <tr><td class="text-muted">Total:</td>
                        <td class="fw-bold" style="color:#ff781f;">${{ number_format($venta->total, 2) }}</td>
                    </tr>
                    <tr><td class="text-muted">Fecha:</td><td>{{ $venta->fecha_venta->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Registrada:</td><td class="small">{{ $venta->created_at->format('d/m/Y H:i') }}</td></tr>
                </table>

                <a href="{{ route('ventas.index') }}" class="btn btn-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Regresar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
