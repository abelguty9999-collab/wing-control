@extends('layouts.app')
@section('title', 'Panel de cocina | Wing Control')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Panel de cocina</h2>
        <p class="text-muted mb-0">Pedidos activos por preparar y en preparación.</p>
    </div>
    <a href="{{ route('cocina.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-clockwise"></i> Actualizar
    </a>
</div>

<div class="row g-3">

    {{-- Pendientes --}}
    <div class="col-md-6">
        <div class="card border-warning h-100">
            <div class="card-header bg-warning text-dark fw-bold">
                <i class="bi bi-clock me-2"></i>
                Pendientes ({{ $pendientes->count() }})
            </div>
            <div class="card-body p-2">
                @forelse($pendientes as $pedido)
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="fw-bold">Mesa {{ $pedido->mesa->numero }}</span>
                                    <small class="text-muted ms-2">Pedido #{{ $pedido->id }}</small>
                                </div>
                                <small class="text-muted">{{ $pedido->created_at->format('H:i') }}</small>
                            </div>
                            @foreach($pedido->detalles as $det)
                                <div class="d-flex align-items-start gap-2 mb-1">
                                    <span class="badge bg-dark">x{{ $det->cantidad }}</span>
                                    <div>
                                        <div class="small fw-semibold">{{ $det->producto->nombre }}</div>
                                        @if($det->salsas->count())
                                            <small class="text-muted">
                                                {{ $det->salsas->pluck('nombre')->join(', ') }}
                                            </small>
                                        @endif
                                        @if($det->observaciones)
                                            <small class="text-danger d-block">{{ $det->observaciones }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if($pedido->observaciones)
                                <div class="alert alert-warning py-1 px-2 mt-2 mb-0 small">
                                    <i class="bi bi-chat-left-text"></i> {{ $pedido->observaciones }}
                                </div>
                            @endif
                            <form action="{{ route('cocina.avanzar', $pedido) }}" method="POST" class="mt-2">
                                @csrf @method('PATCH')
                                <button class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-fire"></i> Iniciar preparación
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle fs-2 d-block mb-2"></i>
                        Sin pedidos pendientes.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- En preparación --}}
    <div class="col-md-6">
        <div class="card border-primary h-100">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-fire me-2"></i>
                En preparación ({{ $enPreparacion->count() }})
            </div>
            <div class="card-body p-2">
                @forelse($enPreparacion as $pedido)
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="fw-bold">Mesa {{ $pedido->mesa->numero }}</span>
                                    <small class="text-muted ms-2">Pedido #{{ $pedido->id }}</small>
                                </div>
                                <small class="text-muted">{{ $pedido->created_at->format('H:i') }}</small>
                            </div>
                            @foreach($pedido->detalles as $det)
                                <div class="d-flex align-items-start gap-2 mb-1">
                                    <span class="badge" style="background:#ff781f;">x{{ $det->cantidad }}</span>
                                    <div>
                                        <div class="small fw-semibold">{{ $det->producto->nombre }}</div>
                                        @if($det->salsas->count())
                                            <small class="text-muted">{{ $det->salsas->pluck('nombre')->join(', ') }}</small>
                                        @endif
                                        @if($det->observaciones)
                                            <small class="text-danger d-block">{{ $det->observaciones }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                            @if($pedido->observaciones)
                                <div class="alert alert-warning py-1 px-2 mt-2 mb-0 small">
                                    <i class="bi bi-chat-left-text"></i> {{ $pedido->observaciones }}
                                </div>
                            @endif
                            <form action="{{ route('cocina.avanzar', $pedido) }}" method="POST" class="mt-2">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-check-circle"></i> Marcar como listo
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle fs-2 d-block mb-2"></i>
                        Sin pedidos en preparación.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
