@extends('layouts.app')

@section('title', 'Detalles de categoría | Wing Control')

@section('content')

<h2 class="fw-bold mb-4">
    Detalles de la categoría
</h2>

<div class="card">

    <div class="card-body p-4">

        <h3 class="fw-bold mb-4">
            {{ $categoria->nombre }}
        </h3>

        <p>
            <strong>Descripción:</strong>
            {{ $categoria->descripcion ?? 'Sin descripción' }}
        </p>

        <p>
            <strong>Estado:</strong>

            @if($categoria->estado)
                <span class="badge bg-success">Activa</span>
            @else
                <span class="badge bg-secondary">Inactiva</span>
            @endif

        </p>

        <p>
            <strong>Fecha de registro:</strong>
            {{ $categoria->created_at->format('d/m/Y H:i') }}
        </p>

        <p>
            <strong>Última actualización:</strong>
            {{ $categoria->updated_at->format('d/m/Y H:i') }}
        </p>

        <hr>

        <a href="{{ route('categorias.edit', $categoria) }}"
           class="btn btn-warning">

            <i class="bi bi-pencil-square"></i>
            Editar

        </a>

        <a href="{{ route('categorias.index') }}"
           class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>
            Regresar

        </a>

    </div>

</div>

@endsection