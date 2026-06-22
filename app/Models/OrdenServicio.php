<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrdenServicio extends Model
{
    use HasFactory;

    protected $table = 'ordenes_servicio';

    protected $fillable = [
        'cliente_id',
        'tecnico_id',
        'fecha_ingreso',
        'fecha_salida',
        'motivo_ingreso',
        'diagnostico_tecnico',
        'trabajo_realizado',
        'observaciones',
        'estado',
        'costo_mano_obra',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'fecha_salida' => 'date',
            'costo_mano_obra' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }

    public function repuestos(): BelongsToMany
    {
        return $this->belongsToMany(Repuesto::class, 'orden_servicio_repuesto')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->withTimestamps();
    }

    public function venta(): HasOne
    {
        return $this->hasOne(Venta::class);
    }

    public function informeTecnico(): HasOne
    {
        return $this->hasOne(InformeTecnico::class);
    }

    public function totalRepuestos(): float
    {
        return (float) $this->repuestos->sum('pivot.subtotal');
    }

    public function totalServicio(): float
    {
        return (float) $this->costo_mano_obra + $this->totalRepuestos();
    }
}
