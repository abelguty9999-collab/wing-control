@extends('layouts.app')
@section('title', 'Editar promoción | Wing Control')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('promociones.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h2 class="fw-bold mb-0">Editar promoción</h2>
        <small class="text-muted">Modifica los datos de la promoción.</small>
    </div>
</div>
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('promociones.update', $promocion) }}" method="POST">
            @csrf @method('PUT')
            @include('promociones.form', ['boton' => 'Actualizar promoción'])
        </form>
    </div>
</div>
@endsection
