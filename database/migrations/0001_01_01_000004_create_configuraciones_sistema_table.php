<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones_sistema', function (Blueprint $table) {
            $table->id();

            // Porcentaje (0-100) de frutas podridas para rechazar un lote
            $table->unsignedTinyInteger('umbral_rechazo_lote')->default(20);

            // Días de anticipación para alertar sobre madurez próxima
            $table->unsignedTinyInteger('dias_alerta_madurez')->default(3);

            // Quién realizó el último cambio de configuración
            $table->foreignId('actualizado_por')
                ->constrained('users')
                ->restrictOnDelete(); // No eliminar usuario si tiene config a su nombre

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones_sistema');
    }
};