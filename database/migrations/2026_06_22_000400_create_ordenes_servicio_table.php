<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes_servicio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('tecnico_id')->nullable()->constrained('tecnicos')->nullOnDelete();
            $table->date('fecha_ingreso');
            $table->date('fecha_salida')->nullable();
            $table->text('motivo_ingreso');
            $table->text('diagnostico_tecnico')->nullable();
            $table->text('trabajo_realizado')->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'Finalizado', 'Entregado'])->default('Pendiente');
            $table->decimal('costo_mano_obra', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_servicio');
    }
};
