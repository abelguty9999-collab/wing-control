<div class="mb-3">

    <label for="nombre" class="form-label fw-bold">
        Nombre de la categoría
    </label>

    <input type="text"
           id="nombre"
           name="nombre"
           maxlength="100"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $categoria->nombre ?? '') }}"
           placeholder="Ejemplo: Alitas"
           required>

    <div class="form-text">
        Ingresa un nombre único de máximo 100 caracteres.
    </div>

    @error('nombre')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-3">

    <label for="descripcion" class="form-label fw-bold">
        Descripción
    </label>

    <textarea id="descripcion"
              name="descripcion"
              rows="4"
              maxlength="500"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Describe la categoría...">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

    <div class="form-text">
        Campo opcional. Máximo 500 caracteres.
    </div>

    @error('descripcion')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<div class="mb-4">

    <label for="estado" class="form-label fw-bold">
        Estado
    </label>

    <select name="estado"
            id="estado"
            class="form-select @error('estado') is-invalid @enderror"
            required>

        <option value="1"
            @selected((string) old('estado', (int) ($categoria->estado ?? true)) === '1')>
            Activa
        </option>

        <option value="0"
            @selected((string) old('estado', (int) ($categoria->estado ?? true)) === '0')>
            Inactiva
        </option>

    </select>

    @error('estado')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

<button type="submit" class="btn btn-wing">

    <i class="bi bi-floppy"></i>
    {{ $boton ?? 'Guardar' }}

</button>

<a href="{{ route('categorias.index') }}"
   class="btn btn-secondary">

    <i class="bi bi-arrow-left"></i>
    Cancelar

</a>