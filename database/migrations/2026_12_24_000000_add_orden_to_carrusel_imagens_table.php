<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hay bases de datos que ya tienen la columna.
        if (Schema::hasColumn('carrusel_imagens', 'orden')) {
            return;
        }

        Schema::table('carrusel_imagens', function (Blueprint $table) {
            $table->unsignedSmallInteger('orden')->default(0)->after('boton_url');
        });

        // Las filas existentes necesitan valores distintos antes de crear el índice único.
        DB::table('carrusel_imagens')->orderBy('id')->pluck('id')
            ->each(fn (int $id, int $orden) => DB::table('carrusel_imagens')->where('id', $id)->update(['orden' => $orden]));

        Schema::table('carrusel_imagens', function (Blueprint $table) {
            $table->unique('orden');
        });
    }

    public function down(): void
    {
        // No se elimina: en algunas bases la columna existía antes de esta migración.
    }
};
