<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Database\Seeders\RolSeeder;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UsuarioSeederTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('roles', function (Blueprint $table): void {
            $table->id('id_rol');
            $table->string('nombre_rol')->unique();
            $table->string('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('usuarios', function (Blueprint $table): void {
            $table->id('id_usuario');
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('estado');
            $table->integer('intentos');
            $table->unsignedBigInteger('id_rol');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function test_it_seeds_users_with_the_defined_roles(): void
    {
        $this->seed(RolSeeder::class);
        $this->seed(UsuarioSeeder::class);

        $this->assertSame(
            'Cajero',
            Usuario::where('email', 'cajero@codemix.test')->firstOrFail()->rol->nombre_rol
        );
    }
}
