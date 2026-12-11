@php($esPedidos = $ruta === 'pedidos.index')

<form action="{{ route($ruta) }}" method="GET" class="row g-2 align-items-end mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <label for="desde" class="form-label">Desde</label>
        <input type="date" id="desde" name="desde" class="form-control" value="{{ $filtros['desde'] ?? '' }}">
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <label for="hasta" class="form-label">Hasta</label>
        <input type="date" id="hasta" name="hasta" class="form-control" value="{{ $filtros['hasta'] ?? '' }}">
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <label for="mesa_id" class="form-label">Mesa</label>
        <select id="mesa_id" name="mesa_id" class="form-select">
            <option value="">Todas las mesas</option>
            @foreach($mesas as $mesa)
                <option value="{{ $mesa->id }}" @selected((string) ($filtros['mesa_id'] ?? '') === (string) $mesa->id)>
                    Mesa {{ $mesa->numero }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <label for="mesero_id" class="form-label">Mesero</label>
        <select id="mesero_id" name="mesero_id" class="form-select">
            <option value="">Todos los meseros</option>
            @foreach($meseros as $mesero)
                <option value="{{ $mesero->id }}" @selected((string) ($filtros['mesero_id'] ?? '') === (string) $mesero->id)>
                    {{ $mesero->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <label for="producto_id" class="form-label">Producto</label>
        <select id="producto_id" name="producto_id" class="form-select">
            <option value="">Todos los productos</option>
            @foreach($productos as $producto)
                <option value="{{ $producto->id }}" @selected((string) ($filtros['producto_id'] ?? '') === (string) $producto->id)>
                    {{ $producto->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    @if($esPedidos)
        <div class="col-6 col-md-4 col-xl-2">
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" name="estado" class="form-select">
                <option value="">Todos los estados</option>
                <option value="pendiente" @selected(($filtros['estado'] ?? '') === 'pendiente')>Pendiente</option>
                <option value="en_preparacion" @selected(($filtros['estado'] ?? '') === 'en_preparacion')>En preparación</option>
                <option value="listo" @selected(($filtros['estado'] ?? '') === 'listo')>Listo</option>
                <option value="entregado" @selected(($filtros['estado'] ?? '') === 'entregado')>Entregado</option>
            </select>
        </div>
    @endif
    <div class="col-12 d-flex flex-wrap gap-2">
        <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i> Filtrar</button>
        @if($esPedidos)
            <a href="{{ route($ruta) }}" class="btn btn-outline-secondary">Limpiar</a>
        @else
            <a href="{{ route($ruta) }}" class="btn btn-outline-secondary">Hoy</a>
            <a href="{{ route($ruta, ['desde' => '', 'hasta' => '']) }}" class="btn btn-outline-secondary">Todas las fechas</a>
        @endif
    </div>
</form>
