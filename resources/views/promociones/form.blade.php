{{-- Formulario reutilizable para promociones --}}
@php
    $esPorcentaje = old('tipo_descuento', $promocion->tipo_descuento ?? 'precio_fijo') === 'porcentaje';
@endphp

<div class="mb-3">
    <label class="form-label fw-bold">Nombre <span class="text-danger">*</span></label>
    <input type="text" name="nombre" maxlength="150"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $promocion->nombre ?? '') }}"
           placeholder="Ejemplo: Combo Familiar" required>
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Descripción</label>
    <textarea name="descripcion" rows="2" maxlength="1000"
              class="form-control @error('descripcion') is-invalid @enderror"
              placeholder="Describe la promoción...">{{ old('descripcion', $promocion->descripcion ?? '') }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="tipo_descuento" class="form-label fw-bold">Tipo de promoción <span class="text-danger">*</span></label>
        <select name="tipo_descuento" id="tipo_descuento"
                class="form-select @error('tipo_descuento') is-invalid @enderror" required>
            <option value="precio_fijo" @selected(!$esPorcentaje)>Combo a precio fijo</option>
            <option value="porcentaje" @selected($esPorcentaje)>Descuento porcentual</option>
        </select>
        @error('tipo_descuento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="valor_descuento" class="form-label fw-bold">
            <span id="etiqueta_valor">{{ $esPorcentaje ? 'Porcentaje de descuento' : 'Precio del combo' }}</span>
            <span class="text-danger">*</span>
        </label>
        <div class="input-group">
            <span class="input-group-text" id="prefijo_valor">{{ $esPorcentaje ? '%' : 'MXN' }}</span>
            <input type="number" id="valor_descuento" name="valor_descuento" step="0.01" min="0.01"
                   max="{{ $esPorcentaje ? '100' : '99999999.99' }}" aria-describedby="ayuda_valor"
                   class="form-control @error('valor_descuento') is-invalid @enderror"
                   value="{{ old('valor_descuento', isset($promocion) ? number_format($promocion->valor_descuento, 2, '.', '') : '') }}"
                   placeholder="0.00" required>
            @error('valor_descuento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-text" id="ayuda_valor">{{ $esPorcentaje ? 'Porcentaje que se resta de los productos elegibles.' : 'Importe final que se cobra por todos los productos incluidos en un combo.' }}</div>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label fw-bold">Estado <span class="text-danger">*</span></label>
        <select name="activa" class="form-select @error('activa') is-invalid @enderror" required>
            <option value="1" @selected((string) old('activa', (int) ($promocion->activa ?? true)) === '1')>Activa</option>
            <option value="0" @selected((string) old('activa', (int) ($promocion->activa ?? true)) === '0')>Inactiva</option>
        </select>
        @error('activa') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Fecha de inicio <span class="text-danger">*</span></label>
        <input type="date" name="fecha_inicio"
               class="form-control @error('fecha_inicio') is-invalid @enderror"
               value="{{ old('fecha_inicio', isset($promocion) ? $promocion->fecha_inicio->toDateString() : '') }}" required>
        @error('fecha_inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">Fecha de fin <span class="text-danger">*</span></label>
        <input type="date" name="fecha_fin"
               class="form-control @error('fecha_fin') is-invalid @enderror"
               value="{{ old('fecha_fin', isset($promocion) ? $promocion->fecha_fin->toDateString() : '') }}" required>
        @error('fecha_fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label class="form-label fw-bold">Productos incluidos</label>
    <div class="form-text mb-2">
        En un combo, indica los productos y cantidades que cubre el precio fijo.
        En un descuento porcentual, la cantidad es el mínimo por producto.
        Si dejas el descuento porcentual sin productos, se aplica a todo el pedido.
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle">
            <thead><tr><th></th><th>Producto</th><th>Categoría</th><th style="width:100px;">Cantidad</th></tr></thead>
            <tbody>
                @foreach($productos as $prod)
                    @php
                        $seleccionado = isset($promocion) && $promocion->productos->contains($prod->id);
                        $cantidad = $seleccionado ? $promocion->productos->find($prod->id)->pivot->cantidad : 1;
                        $cantidadOld = old("cantidades.{$prod->id}", $cantidad);
                        $checkOld = session()->hasOldInput() ? in_array($prod->id, (array) old('productos')) : $seleccionado;
                    @endphp
                    <tr>
                        <td>
                            <input type="checkbox" name="productos[]"
                                   value="{{ $prod->id }}" class="form-check-input producto-check"
                                   data-id="{{ $prod->id }}"
                                   {{ $checkOld ? 'checked' : '' }}>
                        </td>
                        <td>{{ $prod->nombre }}</td>
                        <td><span class="badge bg-secondary">{{ $prod->categoria->nombre ?? '—' }}</span></td>
                        <td>
                            <input type="number" name="cantidades[{{ $prod->id }}]"
                                   value="{{ $cantidadOld }}"
                                   min="1" max="99" class="form-control form-control-sm cantidad-input"
                                   data-id="{{ $prod->id }}"
                                   {{ $checkOld ? '' : 'disabled' }}>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<button type="submit" class="btn btn-wing">
    <i class="bi bi-floppy"></i> {{ $boton ?? 'Guardar' }}
</button>
<a href="{{ route('promociones.index') }}" class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Cancelar
</a>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Habilitar/deshabilitar campo cantidad según checkbox
    document.querySelectorAll('.producto-check').forEach(function (cb) {
        cb.addEventListener('change', function () {
            const input = document.querySelector('.cantidad-input[data-id="' + this.dataset.id + '"]');
            if (input) input.disabled = !this.checked;
        });
    });

    const tipo = document.getElementById('tipo_descuento');
    const valor = document.getElementById('valor_descuento');
    const prefijo = document.getElementById('prefijo_valor');
    const etiqueta = document.getElementById('etiqueta_valor');
    const ayuda = document.getElementById('ayuda_valor');
    tipo.addEventListener('change', function () {
        const porcentaje = this.value === 'porcentaje';
        etiqueta.textContent = porcentaje ? 'Porcentaje de descuento' : 'Precio del combo';
        prefijo.textContent = porcentaje ? '%' : 'MXN';
        valor.max = porcentaje ? '100' : '99999999.99';
        valor.value = '';
        ayuda.textContent = porcentaje
            ? 'Porcentaje que se resta de los productos elegibles.'
            : 'Importe final que se cobra por todos los productos incluidos en un combo.';
    });
});
</script>
