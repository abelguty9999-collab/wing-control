@extends('layouts.app')
@section('title', 'Editar ingrediente | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('ingredientes.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Editar ingrediente</h2>
        <small class="text-muted">Modifica los datos del ingrediente.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('ingredientes.update', $ingrediente) }}" method="POST">
            @csrf
            @method('PUT')
            @include('ingredientes.form', ['boton' => 'Actualizar ingrediente'])
        </form>
    </div>
</div>

@endsection
