<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador PELAEZ',
            'email' => 'admin@pelaezmotors.test',
            'password' => 'password123',
            'role' => 'administrador',
            'activo' => true,
        ]);

        $tecnicoUser = User::create([
            'name' => 'Tecnico Principal',
            'email' => 'tecnico@pelaezmotors.test',
            'password' => 'password123',
            'role' => 'tecnico',
            'activo' => true,
        ]);

        Cliente::insert([
            ['dni' => '45871236', 'nombre' => 'Carlos', 'apellido' => 'Mendoza', 'telefono' => '987654321', 'email' => 'carlos@example.com', 'direccion' => 'Av. Los Motores 125', 'created_at' => now(), 'updated_at' => now()],
            ['dni' => '70451289', 'nombre' => 'Lucia', 'apellido' => 'Ramos', 'telefono' => '956321478', 'email' => 'lucia@example.com', 'direccion' => 'Jr. Talleres 420', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Tecnico::create([
            'nombre' => 'Marco',
            'apellido' => 'Salazar',
            'especialidad' => 'Diagnostico electronico',
            'telefono' => '999888777',
            'estado' => 'activo',
            'user_id' => $tecnicoUser->id,
        ]);

        Repuesto::insert([
            ['codigo' => 'FLT-001', 'nombre' => 'Filtro de aceite', 'descripcion' => 'Filtro compatible multimarca', 'stock' => 25, 'stock_minimo' => 5, 'precio' => 38.50, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
            ['codigo' => 'BJA-220', 'nombre' => 'Bujia iridium', 'descripcion' => 'Bujia de alto rendimiento', 'stock' => 40, 'stock_minimo' => 8, 'precio' => 32.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
            ['codigo' => 'PAD-015', 'nombre' => 'Pastillas de freno', 'descripcion' => 'Juego delantero', 'stock' => 4, 'stock_minimo' => 5, 'precio' => 145.00, 'estado' => 'activo', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
