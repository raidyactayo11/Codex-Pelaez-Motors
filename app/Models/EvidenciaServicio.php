<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvidenciaServicio extends Model
{
    use HasFactory;

    protected $table = 'evidencias_servicio';

    protected $fillable = ['orden_servicio_id', 'tipo', 'imagen', 'descripcion'];

    public function ordenServicio(): BelongsTo
    {
        return $this->belongsTo(OrdenServicio::class);
    }
}
