@extends('layouts.app')
@section('title', 'Registrar entrada | Wing Control')
@section('content')

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Registrar entrada</h2>
        <small class="text-muted">Incrementa la existencia de un ingrediente.</small>
    </div>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-4">
        <form action="{{ route('inventario.entrada.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Ingrediente <span class="text-danger">*</span></label>
                <select name="ingrediente_id"
                        class="form-select @error('ingrediente_id') is-invalid @enderror" required>
                    <option value="">— Selecciona —</option>
                    @foreach($ingredientes as $ing)
                        <option value="{{ $ing->id }}" {{ old('ingrediente_id') == $ing->id ? 'selected' : '' }}>
                            {{ $ing->nombre }} ({{ $ing->unidad_medida }})
                            — Disponible: {{ number_format($ing->cantidad_disponible, 3) }}
                        </option>
                    @endforeach
                </select>
                @error('ingrediente_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Cantidad <span class="text-danger">*</span></label>
                <input type="number" name="cantidad" step="0.001" min="0.001"
                       class="form-control @error('cantidad') is-invalid @enderror"
                       value="{{ old('cantidad') }}" placeholder="0.000" required>
                @error('cantidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Motivo</label>
                <input type="text" name="motivo" class="form-control"
                       value="{{ old('motivo') }}" placeholder="Compra, donación...">
            </div>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-box-arrow-in-down"></i> Registrar entrada
            </button>
            <a href="{{ route('inventario.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
        </form>
    </div>
</div>
@endsection
