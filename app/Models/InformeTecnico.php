<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InformeTecnico extends Model
{
    use HasFactory;

    protected $table = 'informes_tecnicos';

    protected $fillable = ['orden_servicio_id', 'tecnico_id', 'fecha', 'resumen', 'estado_final'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
        ];
    }

    public function ordenServicio(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class);
    }

    public function tecnico(): BelongsTo
    {
        return $this->belongsTo(Tecnico::class);
    }
}
