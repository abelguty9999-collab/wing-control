{{-- Formulario reutilizable para mesas --}}

<div class="mb-3">
    <label for="numero" class="form-label fw-bold">
        Número de mesa <span class="text-danger">*</span>
    </label>
    <input type="number" id="numero" name="numero" min="1" max="999"
           class="form-control @error('numero') is-invalid @enderror"
           value="{{ old('numero', $mesa->numero ?? '') }}"
           placeholder="Ejemplo: 1" required>
    <div class="form-text">Número único que identifica la mesa. Del 1 al 999.</div>
    @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="capacidad" class="form-label fw-bold">
        Capacidad <span class="text-danger">*</span>
    </label>
    <input type="number" id="capacidad" name="capacidad" min="1" max="20"
           class="form-control @error('capacidad') is-invalid @enderror"
           value="{{ old('capacidad', $mesa->capacidad ?? '') }}"
           placeholder="Ejemplo: 4" required>
    <div class="form-text">Número máximo de personas que pueden sentarse. Del 1 al 20.</div>
    @error('capacidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="estado" class="form-label fw-bold">
        Estado <span class="text-danger">*</span>
    </label>
    <select id="estado" name="estado"
            class="form-select @error('estado') is-invalid @enderror" required>
        <option value="disponible"
            {{ old('estado', $mesa->estado ?? 'disponible') === 'disponible' ? 'selected' : '' }}>
            Disponible
        </option>
        <option value="ocupada"
            {{ old('estado', $mesa->estado ?? '') === 'ocupada' ? 'selected' : '' }}>
            Ocupada
        </option>
        <option value="reservada"
            {{ old('estado', $mesa->estado ?? '') === 'reservada' ? 'selected' : '' }}>
            Reservada
        </option>
    </select>
    <div class="form-text">
        El estado cambia automáticamente al registrar y cerrar pedidos.
    </div>
    @error('estado') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('mesas.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>
