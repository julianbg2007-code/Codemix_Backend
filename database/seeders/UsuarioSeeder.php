<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $administrador = Rol::where(
            'nombre_rol', 'Administrador'
        )->firstOrFail();

        $cajero = Rol::where(
            'nombre_rol', 'Cajero'
        )->firstOrFail();

        $bodega = Rol::where(
            'nombre_rol', 'Bodega'
        )->firstOrFail();

        Usuario::firstOrCreate(
            ['email' => 'admin@codemix.test'],
            [
                'nombre' => 'Administrador Codemix',
                'password' => Hash::make('Codemix123*'),
                'estado' => 'activo',
                'intentos' => 0,
                'id_rol' => $administrador->id_rol,
            ]
        );

        Usuario::firstOrCreate(
            ['email' => 'cajero@codemix.test'],
            [
                'nombre' => 'Cajero Codemix',
                'password' => Hash::make('Codemix123*'),
                'estado' => 'activo',
                'intentos' => 0,
                'id_rol' => $cajero->id_rol,
            ]
        );

        Usuario::firstOrCreate(
            ['email' => 'bodega@codemix.test'],
            [
                'nombre' => 'Bodega Codemix',
                'password' => Hash::make('Codemix123*'),
                'estado' => 'activo',
                'intentos' => 0,
                'id_rol' => $bodega->id_rol,
            ]
        );

        Usuario::factory()->count(7)->create([
            'id_rol' => $cajero->id_rol,
        ]);
    }
}
