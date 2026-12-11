@extends('layouts.app')

@section('title', 'Editar categoría | Wing Control')

@section('content')

<h2 class="fw-bold mb-4">
    Editar categoría
</h2>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('categorias.update', $categoria) }}"
              method="POST">

            @csrf
            @method('PUT')

            @include('categorias.form', [
                'boton' => 'Actualizar categoría'
            ])

        </form>

    </div>

</div>

@endsection