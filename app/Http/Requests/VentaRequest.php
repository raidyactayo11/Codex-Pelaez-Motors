<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VentaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $detalles = collect($this->input('detalles', []))
            ->filter(fn ($item) => ! empty($item['descripcion']) && ! empty($item['cantidad']))
            ->values()
            ->all();

        $this->merge(['detalles' => $detalles]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'orden_servicio_id' => ['nullable', 'exists:ordenes_servicio,id'],
            'fecha' => ['required', 'date'],
            'tipo' => ['required', Rule::in(['repuestos', 'servicio', 'mixto'])],
            'metodo_pago' => ['required', Rule::in(['efectivo', 'tarjeta', 'transferencia', 'yape', 'plin'])],
            'estado_yape' => ['nullable', Rule::in(['pendiente', 'confirmado'])],
            'comprobante_yape' => ['nullable', 'image', 'max:4096'],
            'detalles' => ['required', 'array', 'min:1'],
            'detalles.*.repuesto_id' => ['nullable', 'exists:repuestos,id'],
            'detalles.*.descripcion' => ['required', 'string', 'max:180'],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1'],
            'detalles.*.precio_unitario' => ['required', 'numeric', 'min:0'],
        ];
    }
}
