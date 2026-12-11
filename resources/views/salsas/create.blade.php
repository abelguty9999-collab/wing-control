@extends('layouts.app')
@section('title', 'Nueva salsa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('salsas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nueva salsa</h2>
        <small class="text-muted">Registra una nueva salsa para alitas y boneless.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('salsas.store') }}" method="POST">
            @csrf
            @include('salsas.form', ['boton' => 'Registrar salsa'])
        </form>
    </div>
</div>

@endsection
