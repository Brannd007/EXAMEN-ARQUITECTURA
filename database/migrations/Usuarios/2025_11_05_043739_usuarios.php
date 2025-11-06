<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('Nombre', 100);
            $table->string('Email', 150)->unique();
            $table->string('Password', 255);
            $table->enum('Rol', ['Alumno', 'Profesor', 'Administrador'])->default('Alumno');
            $table->enum('Estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->timestamp('Fecha_registro')->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
