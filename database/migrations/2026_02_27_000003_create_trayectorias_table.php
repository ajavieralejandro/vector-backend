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
        Schema::create('trayectorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('escuela_id')->constrained('escuelas')->onDelete('cascade');
            $table->foreignId('alumno_id')->constrained('alumnos')->onDelete('cascade');
            $table->string('rama')->nullable();
            $table->string('tipo')->nullable();
            $table->string('evaluacion_tipo')->nullable();
            $table->string('for_c')->nullable();
            $table->date('fecha')->nullable();
            $table->decimal('nota', 5, 2)->nullable();
            $table->unsignedTinyInteger('cantidad_trimestres')->nullable();
            $table->string('cierre_trim')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('escuela_id');
            $table->index('alumno_id');
            $table->index('fecha');
            $table->index('tipo');
            $table->index('rama');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trayectorias');
    }
};
