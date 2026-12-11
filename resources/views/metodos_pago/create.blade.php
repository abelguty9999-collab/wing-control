@extends('layouts.app')
@section('title', 'Nuevo método de pago | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('metodos-pago.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nuevo método de pago</h2>
        <small class="text-muted">Registra un método de pago aceptado en el restaurante.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('metodos-pago.store') }}" method="POST">
            @csrf
            @include('metodos_pago.form', ['boton' => 'Registrar método'])
        </form>
    </div>
</div>

@endsection
