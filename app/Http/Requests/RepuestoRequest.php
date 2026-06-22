<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RepuestoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $repuestoId = $this->route('repuesto')?->id;

        return [
            'codigo' => ['required', 'string', 'max:50', Rule::unique('repuestos', 'codigo')->ignore($repuestoId)],
            'nombre' => ['required', 'string', 'max:150'],
            'categoria' => ['nullable', 'string', 'max:120'],
            'descripcion' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
            'precio' => ['required', 'numeric', 'min:0'],
            'imagen' => ['nullable', 'image', 'max:2048'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
        ];
    }
}
