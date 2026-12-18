<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_analisis', function (Blueprint $table) {
            // Acción que el operador confirmó haber tomado
            // null = pendiente de confirmar
            $table->enum('accion_tomada', [
                'vendido',          // Fresca → vendida al cliente
                'consumo_rapido',   // Madura → vendida con descuento / consumo inmediato
                'procesado',        // Madura → derivada a jugos, mermelada, etc.
                'desechado',        // Podrida → descartada
                'devuelto',         // Podrida → devuelta al proveedor
                'pendiente',        // Sin confirmar aún
            ])->nullable()->after('recomendacion_accion');

            // Momento en que el operador confirmó la acción
            $table->timestamp('accion_confirmada_en')->nullable()->after('accion_tomada');

            $table->index('accion_tomada');
        });
    }

    public function down(): void
    {
        Schema::table('historial_analisis', function (Blueprint $table) {
            $table->dropIndex(['accion_tomada']);
            $table->dropColumn(['accion_tomada', 'accion_confirmada_en']);
        });
    }
};