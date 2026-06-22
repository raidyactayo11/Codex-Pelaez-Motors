<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informes_tecnicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_servicio_id')->unique()->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->foreignId('tecnico_id')->nullable()->constrained('tecnicos')->nullOnDelete();
            $table->date('fecha');
            $table->text('resumen');
            $table->string('estado_final')->default('Finalizado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informes_tecnicos');
    }
};
