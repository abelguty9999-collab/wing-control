@extends('layouts.app')

@section('title', 'Inicio | Wing Control')

@section('content')

@if(auth()->user()->esAdmin())
@include('dashboard.resumen')

<h3 class="h5 fw-bold mt-4 mb-3">Catálogos</h3>
<div class="row g-3 mb-3">

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <i class="bi bi-tags fs-1 text-warning"></i>
                <h6 class="text-muted mt-2">Categorías</h6>
                <h2 class="fw-bold mb-0">{{ $totalCategorias }}</h2>
                <a href="{{ route('categorias.index') }}" class="text-decoration-none text-dark small">
                    Ver categorías <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <i class="bi bi-basket fs-1 text-primary"></i>
                <h6 class="text-muted mt-2">Productos</h6>
                <h2 class="fw-bold mb-0">{{ $totalProductos }}</h2>
                <small class="text-muted">{{ $productosDisponibles }} disponibles</small><br>
                <a href="{{ route('productos.index') }}" class="text-decoration-none text-dark small">
                    Ver productos <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <i class="bi bi-droplet-fill fs-1" style="color:#ff781f;"></i>
                <h6 class="text-muted mt-2">Salsas</h6>
                <h2 class="fw-bold mb-0">{{ $totalSalsas }}</h2>
                <a href="{{ route('salsas.index') }}" class="text-decoration-none text-dark small">
                    Ver salsas <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100">
            <div class="card-body">
                <i class="bi bi-box-seam fs-1 text-secondary"></i>
                <h6 class="text-muted mt-2">Ingredientes</h6>
                <h2 class="fw-bold mb-0">{{ $totalIngredientes }}</h2>
                @if($ingredientesStockBajo > 0)
                    <span class="badge bg-warning text-dark small">
                        <i class="bi bi-exclamation-triangle"></i>
                        {{ $ingredientesStockBajo }} con stock bajo
                    </span>
                @else
                    <small class="text-success">Stock normal</small>
                @endif
                <br>
                <a href="{{ route('ingredientes.index') }}" class="text-decoration-none text-dark small">
                    Ver ingredientes <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>

@else
    <div class="mb-4">
        <h2 class="fw-bold">Bienvenido a Wing Control</h2>
        <div class="d-flex flex-wrap gap-2">
            @if(auth()->user()->esMesero())
                <a href="{{ route('mesas.index') }}" class="btn btn-outline-dark">Mesas</a>
                <a href="{{ route('pedidos.index') }}" class="btn btn-outline-dark">Pedidos</a>
                <a href="{{ route('ventas.index') }}" class="btn btn-outline-dark">Ventas</a>
            @elseif(auth()->user()->esCocina())
                <a href="{{ route('cocina.index') }}" class="btn btn-outline-dark">Pedidos de cocina</a>
            @endif
        </div>
    </div>
@endif

@endsection
