@extends('layouts.app')

@section('title', 'Editar producto | Wing Control')

@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Editar producto</h2>
        <small class="text-muted">Modifica los campos que necesites y guarda los cambios.</small>
    </div>
</div>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('productos.update', $producto) }}" method="POST">
            @csrf
            @method('PUT')
            @include('productos.form', ['boton' => 'Actualizar producto'])
        </form>

    </div>

</div>

@endsection
