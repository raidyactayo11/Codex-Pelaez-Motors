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
        'vehiculo_id',
        'tecnico_id',
        'fecha_ingreso',
        'fecha_salida',
        'tipo_servicio',
        'motivo_ingreso',
        'sintomas_reportados',
        'diagnostico_tecnico',
        'trabajo_realizado',
        'observaciones',
        'recomendaciones',
        'observaciones_finales',
        'firma_digital',
        'estado',
        'archivado',
        'fecha_archivado',
        'fecha_inicio_tecnico',
        'fecha_fin_tecnico',
        'costo_mano_obra',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'fecha_salida' => 'date',
            'archivado' => 'boolean',
            'fecha_archivado' => 'datetime',
            'fecha_inicio_tecnico' => 'datetime',
            'fecha_fin_tecnico' => 'datetime',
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

    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class);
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

    public function insumos(): BelongsToMany
    {
        return $this->belongsToMany(Insumo::class, 'orden_servicio_insumo')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->withTimestamps();
    }

    public function evidencias(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EvidenciaServicio::class);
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
        return (float) $this->costo_mano_obra + $this->totalRepuestos() + (float) $this->insumos->sum('pivot.subtotal');
    }

    public function scopeActivas($query)
    {
        return $query->where('archivado', false);
    }

    public function scopeArchivadas($query)
    {
        return $query->where('archivado', true);
    }

    public function estaEnTrabajo(): bool
    {
        return ! $this->archivado && in_array($this->estado, ['Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'En Proceso'], true);
    }
}
