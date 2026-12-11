@extends('layouts.app')
@section('title', 'Editar usuario | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Editar usuario</h2>
        <small class="text-muted">Modifica los datos de {{ $usuario->name }}.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')
            @include('usuarios.form', ['boton' => 'Actualizar usuario', 'esEdicion' => true])
        </form>
    </div>
</div>

@endsection
