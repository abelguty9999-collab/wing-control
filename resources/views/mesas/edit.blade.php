@extends('layouts.app')
@section('title', 'Editar mesa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Editar Mesa {{ $mesa->numero }}</h2>
        <small class="text-muted">Modifica los datos de la mesa.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('mesas.update', $mesa) }}" method="POST">
            @csrf
            @method('PUT')
            @include('mesas.form', ['boton' => 'Actualizar mesa'])
        </form>
    </div>
</div>

@endsection
