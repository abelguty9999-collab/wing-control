{{-- Formulario reutilizable para métodos de pago --}}

<div class="mb-3">
    <label for="nombre" class="form-label fw-bold">
        Nombre <span class="text-danger">*</span>
    </label>
    <input type="text" id="nombre" name="nombre" maxlength="100"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $metodo->nombre ?? '') }}"
           placeholder="Ejemplo: Efectivo" required>
    <div class="form-text">Nombre único del método de pago, máximo 100 caracteres.</div>
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="activo" class="form-label fw-bold">
        Estado <span class="text-danger">*</span>
    </label>
    <select id="activo" name="activo"
            class="form-select @error('activo') is-invalid @enderror" required>
        <option value="1" @selected((string) old('activo', (int) ($metodo->activo ?? true)) === '1')>Activo</option>
        <option value="0" @selected((string) old('activo', (int) ($metodo->activo ?? true)) === '0')>Inactivo</option>
    </select>
    <div class="form-text">
        Los métodos inactivos no estarán disponibles al registrar ventas.
    </div>
    @error('activo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('metodos-pago.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>
