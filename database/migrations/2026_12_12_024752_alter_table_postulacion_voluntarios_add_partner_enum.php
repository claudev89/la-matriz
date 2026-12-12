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
        Schema::table('postulacion_voluntarios', function (Blueprint $table) {
            $table->enum('rol', ['Monitor', 'Artista', 'Staff', 'Partner'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('postulacion_voluntarios', function (Blueprint $table) {
            $table->enum('rol', ['Monitor', 'Artista', 'Staff'])->change();
        });
    }
};
