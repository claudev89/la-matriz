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
        Schema::create('postulacion_voluntarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 25);
            $table->string('apellidos', 42);
            $table->string('email');
            $table->unsignedInteger('telefono');
            $table->set('rol', ['monitor', 'artista', 'staff']);
            $table->string('mensaje')->nullable();
            $table->boolean('activo')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postulacion_voluntarios');
    }
};
