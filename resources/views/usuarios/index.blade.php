@extends('layouts.app')

@section('title', 'Usuarios | Wing Control')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h2 class="fw-bold">Usuarios</h2>
        <p class="text-muted mb-0">Administración de cuentas y roles del sistema.</p>
    </div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-wing">
        <i class="bi bi-plus-circle"></i>
        Nuevo usuario
    </a>
</div>

<div class="card">
    <div class="card-body">

        <form action="{{ route('usuarios.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="buscar" class="form-control"
                       placeholder="Buscar por nombre o correo..."
                       value="{{ $buscar }}">
            </div>
            <div class="col-md-2">
                <select name="rol" class="form-select">
                    <option value="">Todos los roles</option>
                    @foreach(\App\Models\User::ROLES as $clave => $etiqueta)
                        <option value="{{ $clave }}" {{ $rol === $clave ? 'selected' : '' }}>
                            {{ $etiqueta }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button class="btn btn-dark" type="submit">
                    <i class="bi bi-search"></i> Buscar
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Limpiar</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $usuario->name }}</div>
                                @if($usuario->id === auth()->id())
                                    <small class="badge bg-secondary">Tú</small>
                                @endif
                            </td>
                            <td class="text-muted">{{ $usuario->email }}</td>
                            <td>
                                @php
                                    $badgeRol = match($usuario->rol) {
                                        'admin'  => 'danger',
                                        'mesero' => 'primary',
                                        'cocina' => 'warning',
                                        default  => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeRol }}">
                                    {{ $usuario->rolEtiqueta() }}
                                </span>
                            </td>
                            <td>
                                @if($usuario->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('usuarios.show', $usuario) }}"
                                   class="btn btn-info btn-sm" title="Ver">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @include('usuarios.retirar-acceso')
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $usuarios->links() }}</div>

    </div>
</div>

@endsection
