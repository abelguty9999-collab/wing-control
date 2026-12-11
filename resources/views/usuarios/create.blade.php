@extends('layouts.app')
@section('title', 'Nuevo usuario | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nuevo usuario</h2>
        <small class="text-muted">Registra un nuevo usuario del sistema.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            @include('usuarios.form', ['boton' => 'Registrar usuario', 'esEdicion' => false])
        </form>
    </div>
</div>

@endsection
