<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <h2 class="fw-bold mb-0">Inventario</h2>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('inventario.entrada') }}" class="btn btn-success">
            <i class="bi bi-box-arrow-in-down"></i> Registrar entrada
        </a>
        <a href="{{ route('inventario.salida') }}" class="btn btn-danger">
            <i class="bi bi-box-arrow-up"></i> Registrar salida
        </a>
    </div>
</div>

<nav class="nav nav-pills flex-wrap gap-1 mb-4" aria-label="Inventario">
    <a href="{{ route('inventario.index') }}"
       class="nav-link {{ request()->routeIs('inventario.index') ? 'active bg-dark' : 'text-dark' }}"
       @if(request()->routeIs('inventario.index')) aria-current="page" @endif>Porciones por producto</a>
    <a href="{{ route('inventario.movimientos') }}"
       class="nav-link {{ request()->routeIs('inventario.movimientos') ? 'active bg-dark' : 'text-dark' }}"
       @if(request()->routeIs('inventario.movimientos')) aria-current="page" @endif>Movimientos de ingredientes</a>
    <a href="{{ route('ingredientes.index') }}" class="nav-link text-dark">Existencias de ingredientes</a>
</nav>
