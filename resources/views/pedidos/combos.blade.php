<section class="card mb-3" aria-labelledby="titulo-combos">
    <div class="card-body">
        <h5 class="fw-bold mb-3" id="titulo-combos">Combos y promociones</h5>

        @if($promocionesVigentes->isEmpty())
            <p class="text-muted small mb-0">No hay combos ni promociones vigentes.</p>
        @else
            <p class="text-muted small mb-3">Puedes aplicar una promoción por pedido. Al agregar un combo se completan las cantidades que falten.</p>
            <div class="row g-2">
                @foreach($promocionesVigentes as $promo)
                    @php($esCombo = $promo->tipo_descuento === 'precio_fijo')
                    <article class="col-md-6">
                        <div class="h-100 d-flex flex-column border rounded p-3" data-tarjeta-promocion>
                            <div class="d-flex justify-content-between gap-2">
                                <h6 class="fw-bold mb-1">{{ $promo->nombre }}</h6>
                                <span class="fw-bold text-nowrap">{{ $promo->valorFormateado() }}</span>
                            </div>
                            @if($promo->descripcion)
                                <p class="text-muted small mb-2">{{ $promo->descripcion }}</p>
                            @endif
                            @if($promo->productos->isNotEmpty())
                                <ul class="small ps-3 mb-3">
                                    @foreach($promo->productos as $producto)
                                        <li>{{ $producto->pivot->cantidad }} × {{ $producto->nombre }}</li>
                                    @endforeach
                                </ul>
                            @elseif(!$esCombo)
                                <p class="text-muted small mb-3">Descuento sobre el subtotal del pedido.</p>
                            @else
                                <p class="text-muted small mb-3">Falta configurar los productos de este combo.</p>
                            @endif
                            <button type="button" class="btn btn-outline-dark btn-sm align-self-start mt-auto"
                                    data-promocion="{{ $promo->id }}" aria-pressed="false"
                                    @disabled($esCombo && $promo->productos->isEmpty())>
                                {{ $esCombo ? 'Agregar combo' : 'Aplicar descuento' }}
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
            <div id="mensaje-combos" class="small text-danger" role="status"></div>
        @endif
    </div>
</section>
