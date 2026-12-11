{{-- Formulario reutilizable para ingredientes --}}

<div class="mb-3">
    <label for="nombre" class="form-label fw-bold">
        Nombre del ingrediente <span class="text-danger">*</span>
    </label>
    <input type="text" id="nombre" name="nombre" maxlength="150"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $ingrediente->nombre ?? '') }}"
           placeholder="Ejemplo: Alitas de pollo" required>
    <div class="form-text">Nombre único de máximo 150 caracteres.</div>
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="unidad_medida" class="form-label fw-bold">
        Unidad de medida <span class="text-danger">*</span>
    </label>
    <select id="unidad_medida" name="unidad_medida"
            class="form-select @error('unidad_medida') is-invalid @enderror" required>
        <option value="">— Selecciona una unidad —</option>
        @foreach($unidades as $u)
            <option value="{{ $u }}"
                {{ old('unidad_medida', $ingrediente->unidad_medida ?? '') === $u ? 'selected' : '' }}>
                @switch($u)
                    @case('kg') kg — Kilogramos @break
                    @case('g') g — Gramos @break
                    @case('L') L — Litros @break
                    @case('mL') mL — Mililitros @break
                    @case('piezas') piezas — Piezas @break
                    @default {{ $u }}
                @endswitch
            </option>
        @endforeach
    </select>
    <div class="form-text">
        Elige la unidad con la que se mide y registra este ingrediente. Debe ser consistente con las recetas.
    </div>
    @error('unidad_medida') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="cantidad_disponible" class="form-label fw-bold">
            Cantidad disponible <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" id="cantidad_disponible" name="cantidad_disponible"
                   step="0.001" min="0"
                   class="form-control @error('cantidad_disponible') is-invalid @enderror"
                   value="{{ old('cantidad_disponible', isset($ingrediente) ? number_format($ingrediente->cantidad_disponible, 3, '.', '') : '0.000') }}"
                   required>
            <span class="input-group-text">
                {{ old('unidad_medida', $ingrediente->unidad_medida ?? '') ?: 'unidad' }}
            </span>
        </div>
        <div class="form-text">Existencia actual en inventario.</div>
        @error('cantidad_disponible') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="existencia_minima" class="form-label fw-bold">
            Existencia mínima <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <input type="number" id="existencia_minima" name="existencia_minima"
                   step="0.001" min="0"
                   class="form-control @error('existencia_minima') is-invalid @enderror"
                   value="{{ old('existencia_minima', isset($ingrediente) ? number_format($ingrediente->existencia_minima, 3, '.', '') : '0.000') }}"
                   required>
            <span class="input-group-text">
                {{ old('unidad_medida', $ingrediente->unidad_medida ?? '') ?: 'unidad' }}
            </span>
        </div>
        <div class="form-text">El sistema alertará si la existencia cae por debajo de este valor.</div>
        @error('existencia_minima') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('ingredientes.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>
