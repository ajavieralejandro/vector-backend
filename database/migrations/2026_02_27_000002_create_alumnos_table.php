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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 50)->unique();
            $table->string('dni', 20)->unique();
            $table->string('nombre_apellido');
            $table->string('curso')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('clave');
            $table->index('dni');
            $table->index('nombre_apellido');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
