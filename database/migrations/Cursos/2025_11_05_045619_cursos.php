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
        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('Titulo', 150);
            $table->text('Descripcion');
            $table->integer('Instructor_id');
            $table->string('Duracion', 50);
            $table->enum('Estado', ['Activo', 'Inactivo'])->default('Activo');
            $table->timestamp('Fecha_creacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
