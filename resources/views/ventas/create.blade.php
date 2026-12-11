@extends('layouts.app')
@section('title', 'Registrar cobro | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Registrar cobro</h2>
        <small class="text-muted">Cobra un pedido entregado y libera la mesa.</small>
    </div>
</div>

<div class="card" style="max-width:650px;">
    <div class="card-body p-4">
        <form action="{{ route('ventas.store') }}" method="POST">
            @csrf

            {{-- Selección de pedido (si no viene preseleccionado) --}}
            @if($pedido)
                <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
                <div class="alert" style="background:#fff3e0; border:1px solid #ff781f;">
                    <div class="fw-bold">Pedido #{{ $pedido->id }} — Mesa {{ $pedido->mesa->numero }}</div>
                    <div class="fs-4 fw-bold mt-1" style="color:#ff781f;">
                        Total: ${{ number_format($pedido->total, 2) }} MXN
                    </div>
                </div>
            @else
                <div class="mb-3">
                    <label class="form-label fw-bold">Pedido a cobrar <span class="text-danger">*</span></label>
                    <select name="pedido_id"
                            class="form-select @error('pedido_id') is-invalid @enderror" required>
                        <option value="">— Selecciona un pedido —</option>
                        @foreach($pedidosSinVenta as $p)
                            <option value="{{ $p->id }}" {{ old('pedido_id') == $p->id ? 'selected' : '' }}>
                                Pedido #{{ $p->id }} — Mesa {{ $p->mesa->numero }}
                                — ${{ number_format($p->total, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('pedido_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            @endif

            <div class="mb-4">
                <label class="form-label fw-bold">Método de pago <span class="text-danger">*</span></label>
                <div class="row g-2">
                    @foreach($metodosPago as $metodo)
                        <div class="col-auto">
                            <div class="form-check form-check-inline border rounded px-3 py-2"
                                 style="cursor:pointer;">
                                <input class="form-check-input" type="radio"
                                       name="metodo_pago_id" value="{{ $metodo->id }}"
                                       id="mp_{{ $metodo->id }}"
                                       {{ old('metodo_pago_id') == $metodo->id ? 'checked' : '' }} required>
                                <label class="form-check-label fw-semibold" for="mp_{{ $metodo->id }}">
                                    @switch($metodo->nombre)
                                        @case('Efectivo') <i class="bi bi-cash me-1"></i> @break
                                        @case('Tarjeta') <i class="bi bi-credit-card me-1"></i> @break
                                        @case('Transferencia') <i class="bi bi-phone me-1"></i> @break
                                        @default <i class="bi bi-wallet me-1"></i>
                                    @endswitch
                                    {{ $metodo->nombre }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('metodo_pago_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-success btn-lg">
                <i class="bi bi-check-circle"></i> Confirmar cobro
            </button>
            <a href="{{ route('pedidos.index') }}" class="btn btn-secondary btn-lg ms-2">Cancelar</a>

        </form>
    </div>
</div>
@endsection
