@extends('layouts.app')
@section('title', 'Detalles del usuario | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Detalles del usuario</h2>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">

        @php
            $badgeRol = match($usuario->rol) {
                'admin'  => 'danger',
                'mesero' => 'primary',
                'cocina' => 'warning',
                default  => 'secondary',
            };
        @endphp

        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center bg-dark"
                 style="width:60px;height:60px;flex-shrink:0;">
                <i class="bi bi-person-fill text-white fs-3"></i>
            </div>
            <div>
                <h3 class="mb-0 fw-bold">{{ $usuario->name }}</h3>
                <span class="badge bg-{{ $badgeRol }}">{{ $usuario->rolEtiqueta() }}</span>
                @if($usuario->id === auth()->id())
                    <span class="badge bg-secondary ms-1">Tú</span>
                @endif
            </div>
        </div>

        <table class="table table-borderless" style="max-width:450px;">
            <tr>
                <td class="text-muted" style="width:160px;">Correo:</td>
                <td>{{ $usuario->email }}</td>
            </tr>
            <tr>
                <td class="text-muted">Rol:</td>
                <td><span class="badge bg-{{ $badgeRol }}">{{ $usuario->rolEtiqueta() }}</span></td>
            </tr>
            <tr>
                <td class="text-muted">Estado:</td>
                <td>
                    @if($usuario->activo)
                        <span class="badge bg-success">Activo</span>
                    @else
                        <span class="badge bg-secondary">Inactivo</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="text-muted">Registrado:</td>
                <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <hr>

        <div class="d-flex gap-2">
            <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Editar
            </a>
            <div>@include('usuarios.retirar-acceso')</div>
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Regresar
            </a>
        </div>

    </div>
</div>

@endsection
