{{-- Formulario reutilizable para crear y editar productos --}}

<div class="mb-3">

    <label for="categoria_id" class="form-label fw-bold">
        Categoría <span class="text-danger">*</span>
    </label>

    <select id="categoria_id"
            name="categoria_id"
            class="form-select @error('categoria_id') is-invalid @enderror"
            required>

        <option value="">— Selecciona una categoría —</option>

        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ (string) old('categoria_id', $producto->categoria_id ?? '') === (string) $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nombre }}
            </option>
        @endforeach

    </select>

    <div class="form-text">
        La categoría clasifica el producto en el menú del restaurante.
    </div>

    @error('categoria_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="nombre" class="form-label fw-bold">
        Nombre del producto <span class="text-danger">*</span>
    </label>

    <input type="text"
           id="nombre"
           name="nombre"
           maxlength="150"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $producto->nombre ?? '') }}"
           placeholder="Ejemplo: Alitas BBQ (6 pzas)"
           required>

    <div class="form-text">
        Nombre único de máximo 150 caracteres.
    </div>

    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="descripcion" class="form-label fw-bold">
        Descripción
    </label>

    <textarea id="descripcion"
              name="descripcion"
              rows="3"
              maxlength="1000"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Describe brevemente el producto...">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>

    <div class="form-text">
        Campo opcional. Máximo 1000 caracteres.
    </div>

    @error('descripcion')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

<div class="mb-3">

    <label for="precio" class="form-label fw-bold">
        Precio (MXN) <span class="text-danger">*</span>
    </label>

    <div class="input-group">
        <span class="input-group-text">$</span>
        <input type="number"
               id="precio"
               name="precio"
               step="0.01"
               min="0.01"
               max="99999.99"
               class="form-control @error('precio') is-invalid @enderror"
               value="{{ old('precio', isset($producto) ? number_format($producto->precio, 2, '.', '') : '') }}"
               placeholder="0.00"
               required>
        <span class="input-group-text">MXN</span>
    </div>

    <div class="form-text">
        Ingresa el precio en pesos mexicanos. Ejemplo: 95.00
    </div>

    @error('precio')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

</div>

<div class="mb-4">

    <label for="disponible" class="form-label fw-bold">
        Disponibilidad <span class="text-danger">*</span>
    </label>

    <select id="disponible"
            name="disponible"
            class="form-select @error('disponible') is-invalid @enderror"
            required>

        <option value="1"
            @selected((string) old('disponible', (int) ($producto->disponible ?? true)) === '1')>
            Disponible
        </option>

        <option value="0"
            @selected((string) old('disponible', (int) ($producto->disponible ?? true)) === '0')>
            No disponible
        </option>

    </select>

    <div class="form-text">
        Puedes retirar el producto del menú con esta opción. Si tiene receta, las porciones se calculan con las existencias de sus ingredientes.
    </div>

    @error('disponible')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

</div>

@if($salsas->isNotEmpty())
    <fieldset class="mb-4">
        <legend class="h5 fw-bold">Salsas para este producto</legend>
        <p class="text-muted small">Las salsas activas seleccionadas estarán disponibles al registrar un pedido.</p>
        <input type="hidden" name="configurar_salsas" value="1">
        @php($salsasElegidas = old('configurar_salsas') ? old('salsas', []) : (isset($producto) ? $producto->salsas->modelKeys() : []))
        <div class="row g-2">
            @foreach($salsas as $salsa)
                <label class="col-sm-6 col-lg-4">
                    <input type="checkbox" class="form-check-input me-1" name="salsas[]" value="{{ $salsa->id }}"
                           @checked(in_array($salsa->id, (array) $salsasElegidas))>
                    {{ $salsa->nombre }} @if(!$salsa->activa)<span class="text-muted">(inactiva)</span>@endif
                </label>
            @endforeach
        </div>
    </fieldset>
@endif

<fieldset class="mb-4">
    <legend class="h5 fw-bold">Receta por unidad de producto</legend>
    <p class="text-muted small">Indica cuánto se consume de cada ingrediente. Deja en blanco los que no se usan.</p>
    @php($cantidadesReceta = isset($producto) ? $producto->recetas->pluck('cantidad', 'ingrediente_id') : collect())

    <div class="row g-3">
        @forelse($ingredientes as $ingrediente)
            <div class="col-sm-6 col-lg-4">
                <label for="receta-{{ $ingrediente->id }}" class="form-label">
                    {{ $ingrediente->nombre }} ({{ $ingrediente->unidad_medida }})
                </label>
                <input type="number" id="receta-{{ $ingrediente->id }}" name="receta[{{ $ingrediente->id }}]"
                       class="form-control @error('receta.'.$ingrediente->id) is-invalid @enderror"
                       min="0.001" max="9999999.999" step="0.001"
                       value="{{ old('receta.'.$ingrediente->id, $cantidadesReceta->get($ingrediente->id)) }}">
            </div>
        @empty
            <div class="col-12">
                <a href="{{ route('ingredientes.create') }}">Registra un ingrediente para configurar la receta.</a>
            </div>
        @endforelse
    </div>
</fieldset>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i>
    {{ $boton ?? 'Guardar' }}
</button>

<a href="{{ route('productos.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i>
    Cancelar
</a>
