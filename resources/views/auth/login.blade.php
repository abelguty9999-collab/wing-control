<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ($esRegistro ?? false) ? 'Crear cuenta' : 'Iniciar sesión' }} | Wing Control</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(ellipse at 50% 0%, #34251e, #181818 58%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .login-card {
            background: white;
            border-radius: 16px;
            padding: clamp(1.5rem, 5vw, 2.25rem);
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        .logo-area {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-area .icon {
            font-size: 2rem;
            color: #ff781f;
        }

        .logo-area h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #181818;
            margin: 0.3rem 0 0.2rem;
        }

        .logo-area p {
            color: #656565;
            font-size: 0.9rem;
            margin: 0;
        }

        .btn-wing {
            background-color: #a74005;
            color: white;
            border: none;
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-wing:hover {
            background-color: #813004;
            color: white;
        }

        .form-control:focus {
            border-color: #ff781f;
            box-shadow: 0 0 0 0.2rem rgba(255, 120, 31, 0.2);
        }
    </style>
</head>
<body>

    <main class="login-card">

        <div class="logo-area">
            <div class="icon"><i class="bi bi-fire"></i></div>
            <h1>WING CONTROL</h1>
            <p>Acceso del personal</p>
        </div>

        {{-- Alertas --}}
        @if(session('error'))
            <div class="alert alert-danger py-2" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success py-2" role="status">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(($esRegistro ?? false) && $errors->any())
            <div class="alert alert-danger py-2" role="alert">
                @foreach($errors->all() as $error)
                    <div><i class="bi bi-dot"></i> {{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if($esRegistro ?? false)
            @include('auth.registro')
        @else
        <h2 class="h5 fw-bold mb-3">Iniciar sesión</h2>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="correo@ejemplo.com"
                           autocomplete="username" maxlength="255" autofocus required
                           @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
                    @error('email')
                        <div class="invalid-feedback" id="error-email">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           autocomplete="current-password" required
                           @error('password') aria-invalid="true" aria-describedby="error-password" @enderror>
                    <button class="btn btn-outline-secondary" type="button"
                            id="toggle-password" aria-controls="password" aria-label="Mostrar contraseña">
                        Mostrar
                    </button>
                    @error('password')
                        <div class="invalid-feedback" id="error-password">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <input type="checkbox" id="recordar" name="recordar"
                           class="form-check-input" value="1" @checked(old('recordar'))>
                    <label for="recordar" class="form-check-label text-muted small">
                        Recordarme
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-wing">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Iniciar sesión
            </button>

        </form>

        <p class="text-center mt-3 mb-0">
            <a href="{{ route('registro') }}">Crear cuenta</a>
        </p>
        @endif

    </main>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const mostrar = input.type === 'password';
            input.type = mostrar ? 'text' : 'password';
            this.textContent = mostrar ? 'Ocultar' : 'Mostrar';
            this.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    </script>

</body>
</html>
