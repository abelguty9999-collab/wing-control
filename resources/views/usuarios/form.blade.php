{{-- Formulario reutilizable para usuarios --}}
{{-- $esEdicion: bool — si true, la contraseña es opcional --}}

<div class="mb-3">
    <label for="name" class="form-label fw-bold">
        Nombre completo <span class="text-danger">*</span>
    </label>
    <input type="text" id="name" name="name" maxlength="100"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $usuario->name ?? '') }}"
           placeholder="Ejemplo: Carlos García" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-bold">
        Correo electrónico <span class="text-danger">*</span>
    </label>
    <input type="email" id="email" name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $usuario->email ?? '') }}"
           placeholder="correo@ejemplo.com" required>
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label fw-bold">
        Contraseña
        @if(!($esEdicion ?? false))
            <span class="text-danger">*</span>
        @else
            <small class="text-muted fw-normal">(dejar en blanco para conservar la actual)</small>
        @endif
    </label>
    <div class="input-group">
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               placeholder="Mínimo 8 caracteres"
               {{ ($esEdicion ?? false) ? '' : 'required' }}>
        <button class="btn btn-outline-secondary" type="button"
                onclick="document.getElementById('password').type = document.getElementById('password').type === 'password' ? 'text' : 'password'"
                title="Mostrar contraseña">
            <i class="bi bi-eye"></i>
        </button>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="form-text">Mínimo 8 caracteres.</div>
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label fw-bold">
        Confirmar contraseña
        @if(!($esEdicion ?? false)) <span class="text-danger">*</span> @endif
    </label>
    <input type="password" id="password_confirmation" name="password_confirmation"
           class="form-control"
           placeholder="Repite la contraseña"
           {{ ($esEdicion ?? false) ? '' : 'required' }}>
</div>

<div class="mb-3">
    <label for="rol" class="form-label fw-bold">
        Rol <span class="text-danger">*</span>
    </label>
    <select id="rol" name="rol"
            class="form-select @error('rol') is-invalid @enderror" required>
        <option value="">— Selecciona un rol —</option>
        @foreach($roles as $clave => $etiqueta)
            <option value="{{ $clave }}"
                {{ old('rol', $usuario->rol ?? '') === $clave ? 'selected' : '' }}>
                {{ $etiqueta }}
            </option>
        @endforeach
    </select>
    <div class="form-text">
        El rol determina las secciones y acciones disponibles para el usuario.
    </div>
    @error('rol') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="activo" class="form-label fw-bold">
        Estado <span class="text-danger">*</span>
    </label>
    <select id="activo" name="activo"
            class="form-select @error('activo') is-invalid @enderror" required>
        <option value="1" @selected((string) old('activo', (int) ($usuario->activo ?? true)) === '1')>Activo</option>
        <option value="0" @selected((string) old('activo', (int) ($usuario->activo ?? true)) === '0')>Inactivo</option>
    </select>
    <div class="form-text">Los usuarios inactivos no pueden iniciar sesión.</div>
    @error('activo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>
