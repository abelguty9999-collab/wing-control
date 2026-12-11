<?php

namespace App\Http\Requests;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HistorialRequest extends FormRequest
{
    public function rules(): array
    {
        $hasta = ['nullable', 'date_format:Y-m-d'];
        if ($this->filled('desde')) {
            $hasta[] = 'after_or_equal:desde';
        }

        return [
            'desde' => ['nullable', 'date_format:Y-m-d'],
            'hasta' => $hasta,
            'mesa_id' => ['nullable', 'integer', 'min:1'],
            'mesero_id' => ['nullable', 'integer', 'min:1'],
            'producto_id' => ['nullable', 'integer', 'min:1'],
            'estado' => ['nullable', Rule::in(Pedido::ESTADOS)],
            'buscar' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            '*.date_format' => 'Ingresa una fecha válida.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
            '*.integer' => 'Selecciona una opción válida en los filtros.',
            '*.min' => 'Selecciona una opción válida en los filtros.',
            'estado.in' => 'Selecciona un estado de pedido válido.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route($this->route()->getName());
    }

    public function opciones(): array
    {
        return [
            'mesas' => Mesa::orderBy('numero')->get(['id', 'numero']),
            'meseros' => User::where('rol', 'mesero')->orWhereHas('pedidos')
                ->orderBy('name')->orderBy('id')->get(['id', 'name']),
            'productos' => Producto::orderBy('nombre')->orderBy('id')->get(['id', 'nombre']),
        ];
    }
}
