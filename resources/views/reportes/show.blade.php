@extends('layouts.app')

@section('title', $titulo.' | Wing Control')

@section('content')
<nav class="nav nav-pills flex-wrap gap-1 mb-4" aria-label="Reportes">
    @foreach($tipos as $clave => $nombre)
        <a href="{{ route('reportes.show', $clave) }}"
           @if($clave === $tipo) aria-current="page" @endif
           class="nav-link {{ $clave === $tipo ? 'active bg-dark' : 'text-dark' }}">{{ $nombre }}</a>
    @endforeach
</nav>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h2 class="fw-bold mb-1">{{ $titulo }}</h2>
        <p class="text-muted mb-0">{{ $periodo }}</p>
    </div>
    @if($exportable)
        <a class="btn btn-wing" href="{{ route('reportes.pdf', ['tipo' => $tipo] + ($esDiario ? ['fecha' => $desde] : ['desde' => $desde, 'hasta' => $hasta]), absolute: false) }}">
            <i class="bi bi-file-earmark-pdf"></i> Descargar PDF
        </a>
    @endif
</div>

<form action="{{ route('reportes.show', $tipo) }}" method="GET" class="row g-2 align-items-end mb-4">
    @if($esDiario)
        <div class="col-auto">
            <label for="fecha" class="form-label">Fecha</label>
            <input id="fecha" name="fecha" type="date" class="form-control" value="{{ $desde }}" required>
        </div>
    @else
        <div class="col-auto">
            <label for="desde" class="form-label">Desde</label>
            <input id="desde" name="desde" type="date" class="form-control" value="{{ $desde }}" required>
        </div>
        <div class="col-auto">
            <label for="hasta" class="form-label">Hasta</label>
            <input id="hasta" name="hasta" type="date" class="form-control" value="{{ $hasta }}" required>
        </div>
    @endif
    <div class="col-auto d-flex gap-2">
        <button class="btn btn-dark" type="submit">Consultar</button>
        <a href="{{ route('reportes.show', $tipo) }}" class="btn btn-outline-secondary">Hoy</a>
    </div>
</form>

@if($tipo === 'inventario')
    <p class="text-muted">Las fechas filtran los movimientos. El saldo mostrado corresponde a la existencia actual.</p>
@endif

@include('reportes.contenido')
@endsection
