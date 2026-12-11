<div class="col-md-6">
    <button type="button" class="btn btn-outline-dark rounded p-2 producto-card w-100 text-start"
            data-id="{{ $prod->id }}" data-nombre="{{ $prod->nombre }}" data-precio="{{ $prod->precio }}"
            data-salsas="{{ $prod->salsas->pluck('id')->join(',') }}">
        <span class="d-flex justify-content-between align-items-center gap-2">
            <span class="fw-semibold small">{{ $prod->nombre }}</span>
            <span class="badge text-bg-dark">{{ '$'.number_format($prod->precio, 2) }}</span>
        </span>
        @if($prod->descripcion)
            <small class="text-muted d-block">{{ Str::limit($prod->descripcion, 50) }}</small>
        @endif
        <small class="d-block" data-porciones></small>
    </button>
</div>
