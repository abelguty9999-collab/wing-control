@extends('layouts.app')
@section('title', 'Nuevo ingrediente | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('ingredientes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nuevo ingrediente</h2>
        <small class="text-muted">Registra un ingrediente para el control de inventario.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('ingredientes.store') }}" method="POST">
            @csrf
            @include('ingredientes.form', ['boton' => 'Registrar ingrediente'])
        </form>
    </div>
</div>

@endsection
