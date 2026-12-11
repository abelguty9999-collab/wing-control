{{-- Formulario reutilizable para salsas --}}

<div class="mb-3">
    <label for="nombre" class="form-label fw-bold">
        Nombre <span class="text-danger">*</span>
    </label>
    <input type="text" id="nombre" name="nombre" maxlength="100"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $salsa->nombre ?? '') }}"
           placeholder="Ejemplo: BBQ Ahumada" required>
    <div class="form-text">Nombre único de máximo 100 caracteres.</div>
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label fw-bold">Descripción</label>
    <textarea id="descripcion" name="descripcion" rows="3" maxlength="500"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Describe brevemente la salsa...">{{ old('descripcion', $salsa->descripcion ?? '') }}</textarea>
    <div class="form-text">Campo opcional. Máximo 500 caracteres.</div>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nivel_picante" class="form-label fw-bold">
        Nivel de picante <span class="text-danger">*</span>
    </label>
    <select id="nivel_picante" name="nivel_picante"
            class="form-select @error('nivel_picante') is-invalid @enderror" required>
        <option value="">— Selecciona un nivel —</option>
        @foreach([1 => '🌶 Suave', 2 => '🌶🌶 Medio', 3 => '🌶🌶🌶 Picante', 4 => '🌶🌶🌶🌶 Muy picante', 5 => '🌶🌶🌶🌶🌶 Extremo'] as $val => $label)
            <option value="{{ $val }}"
                {{ (string) old('nivel_picante', $salsa->nivel_picante ?? '') === (string) $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    <div class="form-text">1 = Suave, 5 = Extremo.</div>
    @error('nivel_picante') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="activa" class="form-label fw-bold">
        Estado <span class="text-danger">*</span>
    </label>
    <select id="activa" name="activa"
            class="form-select @error('activa') is-invalid @enderror" required>
        <option value="1" @selected((string) old('activa', (int) ($salsa->activa ?? true)) === '1')>Activa</option>
        <option value="0" @selected((string) old('activa', (int) ($salsa->activa ?? true)) === '0')>Inactiva</option>
    </select>
    @error('activa') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('salsas.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>
