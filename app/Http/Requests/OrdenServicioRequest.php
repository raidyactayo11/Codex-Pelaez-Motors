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

        $insumos = collect($this->input('insumos', []))
            ->filter(fn ($item) => ! empty($item['id']) && ! empty($item['cantidad']))
            ->values()
            ->all();

        $evidencias = collect($this->file('evidencias', []))
            ->filter(fn ($item) => ! empty($item['imagen']))
            ->values()
            ->all();

        $this->merge(['repuestos' => $repuestos, 'insumos' => $insumos]);
        $this->files->set('evidencias', $evidencias);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['required', 'exists:clientes,id'],
            'vehiculo_id' => ['nullable', 'exists:vehiculos,id'],
            'tecnico_id' => ['nullable', 'exists:tecnicos,id'],
            'fecha_ingreso' => ['required', 'date'],
            'fecha_salida' => ['nullable', 'date', 'after_or_equal:fecha_ingreso'],
            'tipo_servicio' => ['required', Rule::in(['Mantenimiento', 'Reparacion'])],
            'motivo_ingreso' => ['required', 'string'],
            'sintomas_reportados' => ['nullable', 'string'],
            'diagnostico_tecnico' => ['nullable', 'string'],
            'trabajo_realizado' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
            'observaciones_finales' => ['nullable', 'string'],
            'firma_digital' => ['nullable', 'image', 'max:2048'],
            'estado' => ['required', Rule::in(['Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'En Proceso', 'Finalizado', 'Entregado'])],
            'costo_mano_obra' => ['required', 'numeric', 'min:0'],
            'repuestos' => ['nullable', 'array'],
            'repuestos.*.id' => ['required_with:repuestos', 'exists:repuestos,id'],
            'repuestos.*.cantidad' => ['required_with:repuestos', 'integer', 'min:1'],
            'insumos' => ['nullable', 'array'],
            'insumos.*.id' => ['required_with:insumos', 'exists:insumos,id'],
            'insumos.*.cantidad' => ['required_with:insumos', 'integer', 'min:1'],
            'evidencias' => ['nullable', 'array'],
            'evidencias.*.tipo' => ['required_with:evidencias', Rule::in(['antes', 'durante', 'despues'])],
            'evidencias.*.imagen' => ['required_with:evidencias', 'image', 'max:4096'],
            'evidencias.*.descripcion' => ['nullable', 'string', 'max:200'],
        ];
    }
}
