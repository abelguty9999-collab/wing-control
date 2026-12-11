<?php

namespace App\Http\Requests;

use App\Services\Reportes;
use Illuminate\Foundation\Http\FormRequest;

class ReporteRequest extends FormRequest
{
    public function rules(): array
    {
        if (in_array($this->route('tipo'), Reportes::DIARIOS, true)) {
            return ['fecha' => 'nullable|date_format:Y-m-d'];
        }

        return [
            'desde' => 'nullable|date_format:Y-m-d',
            'hasta' => $this->filled('desde') ? 'nullable|date_format:Y-m-d|after_or_equal:desde' : 'nullable|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            '*.date_format' => 'Ingresa una fecha válida.',
            'hasta.after_or_equal' => 'La fecha final debe ser igual o posterior a la inicial.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('reportes.show', $this->route('tipo'));
    }
}
