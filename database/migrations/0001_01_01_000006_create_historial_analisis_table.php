<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_analisis', function (Blueprint $table) {
            $table->id();

            // Operador que realizó el análisis
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Lote al que pertenece el análisis (puede ser nulo si es análisis suelto)
            $table->foreignId('lote_id')
                ->nullable()
                ->constrained('lotes')
                  ->nullOnDelete(); // Si se borra el lote, el análisis queda sin lote (no se pierde)

            // Tipo de fruta analizada
            $table->foreignId('fruta_id')
                ->constrained('frutas_catalogos')
                ->restrictOnDelete();

            // Resultado de la predicción del modelo IA
            $table->enum('estado_predicho', ['Fresca', 'Madura', 'Podrida']);

            // Porcentaje de confianza retornado por el modelo (ej: 94.50)
            $table->decimal('confianza_ia', 5, 2);

            // Texto de recomendación generado según el estado predicho
            $table->string('recomendacion_accion');

            // Ruta relativa de la imagen capturada y almacenada
            $table->string('ruta_imagen');

            // Costo estimado de pérdida en Soles si la fruta está podrida
            // Calculado: (peso_promedio_unidad_gramos / 1000) * precio_promedio_kilo
            $table->decimal('costo_estimado_perdida', 10, 2)->default(0.00);

            $table->timestamp('creado_en')->useCurrent();
            $table->timestamps();

            // Índices para reportería y filtros frecuentes
            $table->index('estado_predicho');
            $table->index('lote_id');
            $table->index('fruta_id');
            $table->index('user_id');
            $table->index('creado_en');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_analisis');
    }
};