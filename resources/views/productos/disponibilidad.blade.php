@php($porciones = $producto->porcionesDisponibles())
@if(!$producto->disponible)
    <span class="badge bg-secondary">No disponible</span>
@elseif($porciones === 0)
    <span class="badge bg-danger">Agotado</span>
@else
    <span class="badge bg-success">Disponible</span>
@endif
<div class="small text-muted mt-1">
    {{ $porciones === null ? 'Sin receta de inventario' : number_format($porciones).' porciones por inventario' }}
</div>
@if($porciones === 0)
    <div class="small text-danger">
        Falta {{ $producto->recetas->filter(fn ($receta) => $receta->ingrediente->existenciaEnMilesimas() < $receta->cantidadEnMilesimas())->pluck('ingrediente.nombre')->join(', ') }}.
    </div>
@endif
