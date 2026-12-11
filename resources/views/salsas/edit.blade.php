@extends('layouts.app')
@section('title', 'Editar salsa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('salsas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Editar salsa</h2>
        <small class="text-muted">Modifica los datos de la salsa y guarda los cambios.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('salsas.update', $salsa) }}" method="POST">
            @csrf
            @method('PUT')
            @include('salsas.form', ['boton' => 'Actualizar salsa'])
        </form>
    </div>
</div>

@endsection
