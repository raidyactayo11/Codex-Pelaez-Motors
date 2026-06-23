<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tecnico extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'apellido', 'especialidad', 'telefono', 'correo', 'estado', 'user_id'];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ordenesServicio(): HasMany
    {
        return $this->hasMany(OrdenServicio::class);
    }

    public function informes(): HasMany
    {
        return $this->hasMany(InformeTecnico::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function estaOcupado(): bool
    {
        return $this->ordenesServicio()
            ->where('archivado', false)
            ->whereIn('estado', ['Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'En Proceso'])
            ->exists();
    }

    public function getDisponibilidadAttribute(): string
    {
        if ($this->estado !== 'activo') {
            return 'Inactivo';
        }

        return $this->estaOcupado() ? 'Ocupado' : 'Libre';
    }
}
