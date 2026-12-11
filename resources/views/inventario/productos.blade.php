@extends('layouts.app')

@section('title', 'Inventario por producto | Wing Control')

@section('content')
    @include('inventario.encabezado')

    <div class="card">
        <div class="card-body">
            <h3 class="h5 fw-bold mb-2">Porciones por producto</h3>
            <p class="text-muted">Las porciones se calculan con el saldo actual de los ingredientes de cada receta. Si dos productos usan un mismo ingrediente, comparten esas existencias.</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Producto</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Disponibilidad</th>
                            <th scope="col">Ingredientes y existencias</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productos as $producto)
                            <tr>
                                <td><a href="{{ route('productos.show', $producto) }}" class="fw-semibold">{{ $producto->nombre }}</a></td>
                                <td>{{ $producto->categoria->nombre }}</td>
                                <td>@include('productos.disponibilidad')</td>
                                <td>
                                    @if($producto->recetas->isNotEmpty())
                                        <details class="small">
                                            <summary>Ver consumo por porción y saldo</summary>
                                            <dl class="mb-0 mt-2">
                                                @foreach($producto->recetas as $receta)
                                                    <dt>{{ $receta->ingrediente->nombre }}</dt>
                                                    <dd class="mb-1">
                                                        {{ number_format($receta->cantidad, 3) }} {{ $receta->ingrediente->unidad_medida }} por porción
                                                        · {{ number_format($receta->ingrediente->cantidad_disponible, 3) }} {{ $receta->ingrediente->unidad_medida }} en inventario
                                                    </dd>
                                                @endforeach
                                            </dl>
                                        </details>
                                    @else
                                        <a href="{{ route('productos.edit', $producto) }}" class="small">Configurar receta</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No hay productos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $productos->links() }}
        </div>
    </div>
@endsection
