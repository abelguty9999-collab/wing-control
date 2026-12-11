@extends('layouts.app')
@section('title', 'Nuevo pedido | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nuevo pedido</h2>
        <small class="text-muted">Selecciona la mesa, agrega productos y registra el pedido.</small>
    </div>
</div>

<form action="{{ route('pedidos.store') }}" method="POST" id="form-pedido">
    @csrf

    <div class="row g-3">

        {{-- Columna izquierda: configuración del pedido --}}
        <div class="col-lg-8">

            {{-- Mesa y observaciones --}}
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Datos del pedido</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Mesa <span class="text-danger">*</span></label>
                            <select name="mesa_id" class="form-select @error('mesa_id') is-invalid @enderror" required>
                                <option value="">— Selecciona —</option>
                                @foreach($mesas as $mesa)
                                    <option value="{{ $mesa->id }}" {{ old('mesa_id') == $mesa->id ? 'selected' : '' }}>
                                        Mesa {{ $mesa->numero }} ({{ $mesa->capacidad }} personas)
                                    </option>
                                @endforeach
                            </select>
                            @error('mesa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Observaciones generales</label>
                            <input type="text" name="observaciones" class="form-control"
                                   value="{{ old('observaciones') }}"
                                   placeholder="Alergias, preferencias especiales...">
                        </div>
                    </div>
                </div>
            </div>

            @include('pedidos.combos')

            {{-- Productos por categoría --}}
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Productos</h5>

                    @foreach($productos as $categoriaNombre => $items)
                        <h6 class="text-muted mb-2">{{ $categoriaNombre }}</h6>
                        <div class="row g-2 mb-3">
                            @foreach($items as $prod)
                                @include('pedidos.producto')
                            @endforeach
                        </div>
                    @endforeach

                </div>
            </div>

        </div>

        {{-- Columna derecha: resumen del pedido --}}
        <div class="col-lg-4">

            <div class="card sticky-top" style="top:80px;">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Resumen del pedido</h5>

                    <div id="items-lista">
                        <p class="text-muted text-center small" id="msg-vacio">
                            Haz clic en un producto para agregarlo.
                        </p>
                    </div>

                    <hr>

                    @include('pedidos.promocion')
                    <p id="aviso-inventario" role="status" class="small text-danger mb-2" hidden></p>

                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total estimado:</span>
                        <span id="total-display" style="color:#ff781f;">$0.00</span>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-wing" id="btn-confirmar" disabled>
                            <i class="bi bi-check-circle"></i> Confirmar pedido
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </div>
</form>

{{-- Modal salsas --}}
<div class="modal fade" id="modal-salsas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Configurar producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="fw-semibold" id="modal-prod-nombre"></p>
                <div class="mb-3">
                    <label class="form-label fw-bold">Cantidad</label>
                    <input type="number" id="modal-cantidad" class="form-control" value="1" min="1" max="50">
                </div>
                <div id="modal-salsas-lista" class="mb-3" style="display:none;">
                    <label class="form-label fw-bold">Salsas disponibles</label>
                    <div id="modal-salsas-checks"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold">Observaciones de esta línea</label>
                    <input type="text" id="modal-obs" class="form-control" placeholder="Opcional...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-wing" id="btn-agregar-item">
                    <i class="bi bi-plus-circle"></i> Agregar
                </button>
            </div>
        </div>
    </div>
</div>

@include('pedidos.captura')

@endsection
