<div class="mb-4">
    <h2 class="fw-bold mb-1">Resumen del día</h2>
    <time datetime="{{ $fecha }}" class="text-muted">{{ $hoy->locale('es')->isoFormat('D [de] MMMM [de] YYYY') }}</time>
</div>

@php($rangoHoy = ['desde' => $fecha, 'hasta' => $fecha])
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6 text-muted">Ventas cobradas</h3>
                <p class="fs-3 fw-bold mb-1">{{ number_format($ventasDia->cantidad) }}</p>
                <a href="{{ route('ventas.index', $rangoHoy) }}" class="small">Ver ventas del día</a>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6 text-muted">Pedidos registrados</h3>
                <p class="fs-3 fw-bold mb-1">{{ number_format($pedidosDia) }}</p>
                <a href="{{ route('pedidos.index', $rangoHoy) }}" class="small">Ver pedidos del día</a>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6 text-muted">Ingresos del día</h3>
                <p class="fs-3 fw-bold mb-1 text-break">${{ number_format($ventasDia->ingresos, 2) }}</p>
                <span class="text-muted small">MXN cobrados</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h6 text-muted">Mesas ocupadas</h3>
                <p class="fs-3 fw-bold mb-1">{{ $mesasOcupadas }} <small class="fs-6 text-muted fw-normal">de {{ $totalMesas }}</small></p>
                <p class="text-muted small mb-1">{{ $mesasDisponibles }} disponibles</p>
                <a href="{{ route('mesas.index', ['estado' => 'ocupada']) }}" class="small">Ver mesas ocupadas</a>
            </div>
        </div>
    </div>
</div>

<section class="card" aria-labelledby="productos-mas-vendidos">
    <div class="card-body">
        <h3 class="h5 fw-bold mb-3" id="productos-mas-vendidos">Productos más vendidos hoy</h3>
        @if($productosMasVendidos->isEmpty())
            <p class="text-muted mb-0">Aún no hay productos cobrados hoy.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col" class="text-end">Unidades vendidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productosMasVendidos as $producto)
                            <tr>
                                <td><a href="{{ route('ventas.index', $rangoHoy + ['producto_id' => $producto->id]) }}">{{ $producto->nombre }}</a></td>
                                <td class="text-end fw-semibold">{{ number_format($producto->unidades) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
