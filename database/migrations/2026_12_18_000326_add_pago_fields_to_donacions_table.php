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
        Schema::table('donacions', function (Blueprint $table) {
            $table->enum('metodo_pago', ['mercadopago', 'transferencia'])
                ->default('mercadopago')->after('mensual');
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])
                ->default('aprobado')->after('metodo_pago');
            $table->string('comprobante')->nullable()->after('estado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donacions', function (Blueprint $table) {
            $table->dropColumn(['metodo_pago', 'estado', 'comprobante']);
        });
    }
};
