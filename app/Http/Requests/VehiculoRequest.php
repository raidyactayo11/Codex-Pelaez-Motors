<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehiculoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vehiculoId = $this->route('vehiculo')?->id;

        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'placa' => ['required', 'string', 'max:20', Rule::unique('vehiculos', 'placa')->ignore($vehiculoId)],
            'marca' => ['required', 'string', 'max:120'],
            'modelo' => ['required', 'string', 'max:120'],
            'anio' => ['nullable', 'integer', 'between:1900,'.(now()->year + 1)],
            'color' => ['nullable', 'string', 'max:80'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
