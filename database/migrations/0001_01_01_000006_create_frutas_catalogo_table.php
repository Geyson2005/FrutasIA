<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('frutas_catalogos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_fruta');                          // Ej: Mango, Limón, Banano
            $table->string('variedad');                              // Ej: Kent, Sutil, Orgánico
            $table->decimal('precio_promedio_kilo', 8, 2);           // S/. por kg
            $table->decimal('peso_promedio_unidad_gramos', 8, 2);    // gramos por unidad
            $table->boolean('activo')->default(true);                // Estado activo/inactivo
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('frutas_catalogos');
    }
};
