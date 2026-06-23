<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->text('sintomas_reportados')->nullable()->after('motivo_ingreso');
            $table->boolean('archivado')->default(false)->after('estado');
            $table->timestamp('fecha_archivado')->nullable()->after('archivado');
            $table->timestamp('fecha_inicio_tecnico')->nullable()->after('fecha_archivado');
            $table->timestamp('fecha_fin_tecnico')->nullable()->after('fecha_inicio_tecnico');
        });
    }

    public function down(): void
    {
        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->dropColumn([
                'sintomas_reportados',
                'archivado',
                'fecha_archivado',
                'fecha_inicio_tecnico',
                'fecha_fin_tecnico',
            ]);
        });
    }
};
