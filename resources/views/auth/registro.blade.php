<h2 class="h5 fw-bold mb-3">Crear cuenta</h2>

<form method="POST" action="{{ route('registro.store') }}">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label fw-semibold">Nombre</label>
        <input type="text" id="name" name="name" class="form-control"
               value="{{ old('name') }}" autocomplete="name" maxlength="100" autofocus required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">Correo electrónico</label>
        <input type="email" id="email" name="email" class="form-control"
               value="{{ old('email') }}" autocomplete="email" maxlength="255" required>
    </div>

    <div class="mb-3">
        <label for="rol" class="form-label fw-semibold">Rol</label>
        <select id="rol" name="rol" class="form-select @error('rol') is-invalid @enderror" required>
            <option value="">Selecciona un rol</option>
            @foreach($roles as $clave => $nombre)
                <option value="{{ $clave }}" @selected(old('rol') === $clave)>{{ $nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">Contraseña</label>
        <input type="password" id="password" name="password" class="form-control"
               autocomplete="new-password" minlength="8" maxlength="72" required
               aria-describedby="password-help">
        <div id="password-help" class="form-text">Usa al menos 8 caracteres.</div>
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label fw-semibold">Confirmar contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
               autocomplete="new-password" minlength="8" maxlength="72" required>
    </div>

    <button type="submit" class="btn btn-wing">Crear cuenta</button>
</form>

<p class="text-center mt-3 mb-0">
    <a href="{{ route('login') }}">Volver a iniciar sesión</a>
</p>
