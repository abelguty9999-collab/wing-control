@extends('layouts.app')
@section('title', 'Nueva promoción | Wing Control')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('promociones.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div>
        <h2 class="fw-bold mb-0">Nueva promoción</h2>
        <small class="text-muted">Registra una promoción especial para el restaurante.</small>
    </div>
</div>
<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('promociones.store') }}" method="POST">
            @csrf
            @include('promociones.form', ['boton' => 'Registrar promoción'])
        </form>
    </div>
</div>
@endsection
