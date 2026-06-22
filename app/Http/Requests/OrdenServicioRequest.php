<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrdenServicioRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $repuestos = collect($this->input('repuestos', []))
            ->filter(fn ($item) => ! empty($item['id']) && ! empty($item['cantidad']))
            ->values()
            ->all();

        $this->merge(['repuestos' => $repuestos]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'tecnico_id' => ['nullable', 'exists:tecnicos,id'],
            'fecha_ingreso' => ['required', 'date'],
            'fecha_salida' => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'motivo_ingreso' => ['required', 'string'],
            'diagnostico_tecnico' => ['nullable', 'string'],
            'trabajo_realizado' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'estado' => ['required', Rule::in(['Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'Finalizado', 'Entregado'])],
            'costo_mano_obra' => ['required', 'numeric', 'min:0'],
            'repuestos' => ['nullable', 'array'],
            'repuestos.*.id' => ['required_with:repuestos', 'exists:repuestos,id'],
            'repuestos.*.cantidad' => ['required_with:repuestos', 'integer', 'min:1'],
        ];
    }
}
