<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Wing Control')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #181818;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            height: 100vh;
        }

        .logo {
            color: #ff781f;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            padding: 22px 10px 16px;
        }

        .sidebar .nav-link {
            color: #cccccc;
            padding: 11px 20px;
            margin: 2px 10px;
            border-radius: 8px;
            font-size: 0.93rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #ff781f;
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
        }

        .sidebar .nav-section {
            font-size: 10px;
            letter-spacing: 1px;
            color: #555;
            text-transform: uppercase;
            padding: 10px 20px 4px;
            margin-top: 4px;
        }

        .contenido {
            margin-left: 250px;
            min-height: 100vh;
        }

        .barra-superior {
            background-color: white;
            padding: 14px 25px;
            border-bottom: 1px solid #dddddd;
        }

        .btn-wing {
            background-color: #ff781f;
            color: white;
            border: none;
        }

        .btn-wing:hover {
            background-color: #dc5c0b;
            color: white;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        .table thead th {
            background-color: #181818;
            color: white;
        }

        .page-link {
            color: #dc5c0b;
        }

        .active > .page-link {
            background-color: #ff781f;
            border-color: #ff781f;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }
            .contenido {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="logo">
            <i class="bi bi-fire"></i>
            WING CONTROL
        </div>

        @auth
        <nav class="nav flex-column pb-4">

            {{-- Inicio: visible para todos --}}
            <a href="{{ route('inicio') }}"
               class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>Inicio
            </a>

            {{-- Catálogos: solo admin --}}
            @if(auth()->user()->esAdmin())

                <div class="nav-section">Catálogos</div>

                <a href="{{ route('categorias.index') }}"
                   class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>Categorías
                </a>

                <a href="{{ route('productos.index') }}"
                   class="nav-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                    <i class="bi bi-basket"></i>Productos
                </a>

                <a href="{{ route('salsas.index') }}"
                   class="nav-link {{ request()->routeIs('salsas.*') ? 'active' : '' }}">
                    <i class="bi bi-droplet-fill"></i>Salsas
                </a>

                <a href="{{ route('ingredientes.index') }}"
                   class="nav-link {{ request()->routeIs('ingredientes.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>Ingredientes
                </a>

                <a href="{{ route('metodos-pago.index') }}"
                   class="nav-link {{ request()->routeIs('metodos-pago.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i>Métodos de pago
                </a>

                <a href="{{ route('promociones.index') }}"
                   class="nav-link {{ request()->routeIs('promociones.*') ? 'active' : '' }}">
                    <i class="bi bi-gift"></i>Promociones
                </a>

            @endif

            <div class="nav-section">Operaciones</div>

            @if(auth()->user()->tieneRol('admin', 'mesero'))
                <a href="{{ route('mesas.index') }}"
                   class="nav-link {{ request()->routeIs('mesas.*') ? 'active' : '' }}">
                    <i class="bi bi-grid-3x3-gap"></i>Mesas
                </a>
                <a href="{{ route('pedidos.index') }}"
                   class="nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>Pedidos
                </a>
                <a href="{{ route('ventas.index') }}"
                   class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>Ventas
                </a>
            @endif

            @if(auth()->user()->tieneRol('admin', 'cocina'))
                <a href="{{ route('cocina.index') }}"
                   class="nav-link {{ request()->routeIs('cocina.*') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i>Cocina
                </a>
            @endif

            @if(auth()->user()->esAdmin())
                <a href="{{ route('inventario.index') }}"
                   class="nav-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>Inventario
                </a>
            @endif

            {{-- Administración: solo admin --}}
            @if(auth()->user()->esAdmin())

                <div class="nav-section">Administración</div>

                <a href="{{ route('usuarios.index') }}"
                   class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>Usuarios
                </a>

                <a href="{{ route('reportes.index') }}"
                   class="nav-link {{ request()->routeIs('reportes.*') && request()->route('tipo') !== 'cierre-de-caja' ? 'active' : '' }}">
                    <i class="bi bi-bar-chart"></i>Reportes
                </a>

                <a href="{{ route('reportes.show', 'cierre-de-caja') }}"
                   class="nav-link {{ request()->routeIs('reportes.*') && request()->route('tipo') === 'cierre-de-caja' ? 'active' : '' }}">
                    <i class="bi bi-calculator"></i>Cierre de caja
                </a>

            @endif

        </nav>
        @endauth

    </aside>

    <main class="contenido">

        <header class="barra-superior d-flex justify-content-between align-items-center">

            <h5 class="mb-0 fw-semibold">Sistema de administración</h5>

            @auth
            <div class="d-flex align-items-center gap-3">

                <div class="text-end">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    @php
                        $badgeRol = match(auth()->user()->rol) {
                            'admin'  => 'danger',
                            'mesero' => 'primary',
                            'cocina' => 'warning',
                            default  => 'secondary',
                        };
                    @endphp
                    <span class="badge bg-{{ $badgeRol }}">
                        {{ auth()->user()->rolEtiqueta() }}
                    </span>
                </div>

                <i class="bi bi-person-circle fs-4 text-muted"></i>

                <form action="{{ route('logout', absolute: false) }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm"
                            title="Cerrar sesión">
                        <i class="bi bi-box-arrow-right"></i>
                        Salir
                    </button>
                </form>

            </div>
            @endauth

        </header>

        <div class="container-fluid p-4">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Corrige los siguientes errores:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
