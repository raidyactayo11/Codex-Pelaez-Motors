<?php

namespace Database\Seeders;

use App\Models\Tecnico;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $administrador = User::where('username', 'Raid')
            ->orWhere('role', 'administrador')
            ->oldest()
            ->first() ?? new User();

        $administrador->fill([
            'name' => 'Raid Rojas',
            'email' => 'raid@pelaezmotors.test',
            'username' => 'Raid',
            'password' => 'raid123',
            'role' => 'administrador',
            'activo' => true,
        ])->save();

        $tecnicos = [
            [
                'name' => 'Alan Ormeño',
                'email' => 'alan@pelaezmotors.test',
                'username' => 'Alan',
                'password' => 'alan123',
                'nombre' => 'Alan',
                'apellido' => 'Ormeño',
                'especialidad' => 'Diagnóstico y mantenimiento',
                'telefono' => '900000001',
            ],
            [
                'name' => 'Fabricio Aguilar',
                'email' => 'fabricio@pelaezmotors.test',
                'username' => 'Fabricio',
                'password' => 'fabricio123',
                'nombre' => 'Fabricio',
                'apellido' => 'Aguilar',
                'especialidad' => 'Mecánica general',
                'telefono' => '900000002',
            ],
            [
                'name' => 'Palomino',
                'email' => 'palomino@pelaezmotors.test',
                'username' => 'Palomino',
                'password' => 'palomino123',
                'nombre' => 'Palomino',
                'apellido' => '',
                'especialidad' => 'Electricidad automotriz',
                'telefono' => '900000003',
            ],
        ];

        foreach ($tecnicos as $index => $datos) {
            $usuario = User::where('username', $datos['username'])->first();

            // Reutiliza el técnico inicial para conservar sus órdenes ya asignadas.
            if (! $usuario && $index === 0) {
                $usuario = User::where('role', 'tecnico')
                    ->whereHas('tecnico')
                    ->oldest()
                    ->first();
            }

            $usuario ??= new User();
            $usuario->fill([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'username' => $datos['username'],
                'password' => $datos['password'],
                'role' => 'tecnico',
                'activo' => true,
            ])->save();

            $tecnico = Tecnico::where('user_id', $usuario->id)->first() ?? new Tecnico();
            $tecnico->fill([
                'nombre' => $datos['nombre'],
                'apellido' => $datos['apellido'],
                'especialidad' => $datos['especialidad'],
                'telefono' => $datos['telefono'],
                'correo' => $datos['email'],
                'estado' => 'activo',
                'user_id' => $usuario->id,
            ])->save();
        }
    }
}
