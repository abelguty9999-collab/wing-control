@extends('layouts.app')

@section('title', 'Sin permiso | Wing Control')

@section('content')

<div class="text-center py-5">

    <i class="bi bi-shield-lock-fill" style="font-size:5rem; color:#ff781f;"></i>

    <h1 class="fw-bold mt-3" style="font-size:4rem;">403</h1>
    <h3 class="text-muted">Sin autorización</h3>
    <p class="text-muted">No tienes permisos para acceder a esta sección.</p>

    <a href="{{ route('inicio') }}" class="btn btn-wing mt-2">
        <i class="bi bi-house"></i>
        Volver al inicio
    </a>

</div>

@endsection
