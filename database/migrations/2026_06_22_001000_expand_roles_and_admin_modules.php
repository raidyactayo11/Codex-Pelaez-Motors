<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('email');
        });

        DB::statement("ALTER TABLE users MODIFY role ENUM('administrador', 'administrativo', 'tecnico', 'cliente') NOT NULL DEFAULT 'administrativo'");

        Schema::table('clientes', function (Blueprint $table) {
            $table->string('foto')->nullable()->after('direccion');
            $table->foreignId('user_id')->nullable()->after('foto')->constrained('users')->nullOnDelete();
        });

        Schema::table('tecnicos', function (Blueprint $table) {
            $table->string('correo')->nullable()->after('telefono');
        });

        Schema::table('repuestos', function (Blueprint $table) {
            $table->string('categoria')->nullable()->after('nombre');
            $table->string('imagen')->nullable()->after('precio');
        });

        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('placa', 20)->unique();
            $table->string('marca');
            $table->string('modelo');
            $table->unsignedSmallInteger('anio')->nullable();
            $table->string('color')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('stock_minimo')->default(5);
            $table->decimal('precio', 10, 2);
            $table->string('imagen')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });

        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->foreignId('vehiculo_id')->nullable()->after('cliente_id')->constrained('vehiculos')->nullOnDelete();
            $table->enum('tipo_servicio', ['Mantenimiento', 'Reparacion'])->default('Mantenimiento')->after('fecha_salida');
            $table->text('recomendaciones')->nullable()->after('observaciones');
            $table->text('observaciones_finales')->nullable()->after('recomendaciones');
            $table->string('firma_digital')->nullable()->after('observaciones_finales');
        });

        DB::statement("ALTER TABLE ordenes_servicio MODIFY estado ENUM('Pendiente', 'En diagnostico', 'En reparacion', 'Esperando repuestos', 'En Proceso', 'Finalizado', 'Entregado') NOT NULL DEFAULT 'Pendiente'");

        Schema::create('orden_servicio_insumo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_servicio_id')->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->foreignId('insumo_id')->constrained('insumos')->restrictOnDelete();
            $table->unsignedInteger('cantidad');
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });

        Schema::create('evidencias_servicio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_servicio_id')->constrained('ordenes_servicio')->cascadeOnDelete();
            $table->enum('tipo', ['antes', 'durante', 'despues']);
            $table->string('imagen');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::table('pagos', function (Blueprint $table) {
            $table->string('comprobante_yape')->nullable()->after('numero_operacion');
            $table->enum('estado_yape', ['pendiente', 'confirmado'])->nullable()->after('comprobante_yape');
            $table->text('informacion_yape')->nullable()->after('estado_yape');
        });
    }

    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropColumn(['comprobante_yape', 'estado_yape', 'informacion_yape']);
        });

        Schema::dropIfExists('evidencias_servicio');
        Schema::dropIfExists('orden_servicio_insumo');

        Schema::table('ordenes_servicio', function (Blueprint $table) {
            $table->dropConstrainedForeignId('vehiculo_id');
            $table->dropColumn(['tipo_servicio', 'recomendaciones', 'observaciones_finales', 'firma_digital']);
        });

        Schema::dropIfExists('insumos');
        Schema::dropIfExists('vehiculos');

        Schema::table('repuestos', function (Blueprint $table) {
            $table->dropColumn(['categoria', 'imagen']);
        });

        Schema::table('tecnicos', function (Blueprint $table) {
            $table->dropColumn('correo');
        });

        Schema::table('clientes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('foto');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
