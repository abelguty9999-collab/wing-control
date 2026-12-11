@extends('layouts.app')
@section('title', 'Nueva mesa | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('mesas.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nueva mesa</h2>
        <small class="text-muted">Registra una nueva mesa del restaurante.</small>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('mesas.store') }}" method="POST">
            @csrf
            @include('mesas.form', ['boton' => 'Registrar mesa'])
        </form>
    </div>
</div>

@endsection
