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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->integer('Usuario_id');
            $table->integer('Curso_id');
            $table->timestamp('Fecha_inscripcion')->nullable();
            $table->decimal('Progreso', 5, 2)->default(0);
            $table->enum('Estado', ['Inscrito','En progreso', 'Completado', 'Cancelado'])->default('En progreso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
