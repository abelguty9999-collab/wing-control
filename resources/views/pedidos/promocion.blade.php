@if($promocionesVigentes->isNotEmpty())
    @php($promocionElegida = old('promocion_id', isset($pedido) ? $pedido->promocionesAplicadas->first()?->promocion_id : null))
    <input type="hidden" id="promocion_id" name="promocion_id" value="{{ $promocionElegida }}">
    <div class="mb-3" id="promocion-seleccionada" hidden>
        <div class="d-flex align-items-start justify-content-between gap-2">
            <strong class="small" id="nombre-promocion"></strong>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="quitar-promocion">Quitar promoción</button>
        </div>
        <div id="requisitos-promocion" class="form-text" aria-live="polite"></div>
    </div>
@endif
