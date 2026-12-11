@extends('layouts.app')

@section('title', 'Nuevo producto | Wing Control')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Nuevo producto</h2>
        <small class="text-muted">Completa los campos para registrar un nuevo producto.</small>
    </div>
</div>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('productos.store') }}" method="POST">
            @csrf
            @include('productos.form', ['boton' => 'Registrar producto'])
        </form>

    </div>

</div>

@endsection
