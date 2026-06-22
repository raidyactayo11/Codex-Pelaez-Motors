<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Insumo;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador PELAEZ',
            'email' => 'admin@pelaezmotors.test',
            'username' => 'admin',
            'password' => 'password123',
            'role' => 'administrador',
            'activo' => true,
        ]);

        $tecnicoUser = User::create([
            'name' => 'Tecnico Principal',
            'email' => 'tecnico@pelaezmotors.test',
            'username' => 'tecnico01',
            'password' => 'password123',
            'role' => 'tecnico',
            'activo' => true,
        ]);

        $cliente1 = Cliente::create(
            ['dni' => '45871236', 'nombre' => 'Carlos', 'apellido' => 'Mendoza', 'telefono' => '987654321', 'email' => 'carlos@example.com', 'direccion' => 'Av. Los Motores 125']
        );
        $cliente2 = Cliente::create(
            ['dni' => '70451289', 'nombre' => 'Lucia', 'apellido' => 'Ramos', 'telefono' => '956321478', 'email' => 'lucia@example.com', 'direccion' => 'Jr. Talleres 420']
        );

        Vehiculo::insert([
            ['cliente_id' => $cliente1->id, 'placa' => 'ABC-123', 'marca' => 'Toyota', 'modelo' => 'Corolla', 'anio' => 2018, 'color' => 'Gris metalico', 'created_at' => now(), 'updated_at' => now()],
            ['cliente_id' => $cliente2->id, 'placa' => 'XYZ-789', 'marca' => 'Hyundai', 'modelo' => 'Tucson', 'anio' => 2020, 'color' => 'Blanco', 'created_at' => now(), 'updated_at' => now()],
        ]);

        /*
            ['dni' => '45871236', 'nombre' => 'Carlos', 'apellido' => 'Mendoza', 'telefono' => '987654321', 'email' => 'carlos@example.com', 'direccion' => 'Av. Los Motores 125', 'created_at' => now(), 'updated_at' => now()],
            ['dni' => '70451289', 'nombre' => 'Lucia', 'apellido' => 'Ramos', 'telefono' => '956321478', 'email' => 'lucia@example.com', 'direccion' => 'Jr. Talleres 420', 'created_at' => now(), 'updated_at' => now()],
        ]);
        */

        Tecnico::create([
            'nombre' => 'Marco',
            'apellido' => 'Salazar',
            'especialidad' => 'Diagnostico electronico',
            'telefono' => '999888777',
            'correo' => 'marco.salazar@pelaezmotors.test',
            'estado' => 'activo',
            'user_id' => $tecnicoUser->id,
        ]);

        Repuesto::insert([
            ['codigo' => 'FLT-001', 'nombre' => 'Filtro de aceite', 'categoria' => 'Motor', 'descripcion' => 'Filtro compatible multimarca', 'stock' => 25, 'stock_minimo' => 5, 'precio' => 38.50, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
            ['codigo' => 'BJA-220', 'nombre' => 'Bujia iridium', 'categoria' => 'Encendido', 'descripcion' => 'Bujia de alto rendimiento', 'stock' => 40, 'stock_minimo' => 8, 'precio' => 32.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
            ['codigo' => 'PAD-015', 'nombre' => 'Pastillas de freno', 'categoria' => 'Frenos', 'descripcion' => 'Juego delantero', 'stock' => 4, 'stock_minimo' => 5, 'precio' => 145.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Insumo::insert([
            ['nombre' => 'Aceite sintetico 5W30', 'stock' => 18, 'stock_minimo' => 6, 'precio' => 52.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Liquido refrigerante', 'stock' => 10, 'stock_minimo' => 4, 'precio' => 28.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
