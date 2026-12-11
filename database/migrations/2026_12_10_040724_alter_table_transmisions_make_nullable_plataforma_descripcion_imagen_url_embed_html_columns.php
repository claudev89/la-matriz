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
        Schema::table('transmisions', function (Blueprint $table) {
            $table->string('plataforma')->nullable()->change();
            $table->string('descripcion')->nullable()->change();
            $table->string('imagen_url', 500)->nullable()->change();
            $table->string('embed_html')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transmisions', function (Blueprint $table) {
            $table->string('plataforma')->change();
            $table->string('descripcion')->change();
            $table->string('imagen_url', 500)->change();
            $table->string('embed_html')->change();

        });
    }
};
