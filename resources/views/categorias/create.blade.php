@extends('layouts.app')

@section('title', 'Nueva categoría | Wing Control')

@section('content')

<h2 class="fw-bold mb-4">
    Nueva categoría
</h2>

<div class="card">

    <div class="card-body p-4">

        <form action="{{ route('categorias.store') }}"
              method="POST">

            @csrf

            @include('categorias.form', [
                'boton' => 'Registrar categoría'
            ])

        </form>

    </div>

</div>

@endsection