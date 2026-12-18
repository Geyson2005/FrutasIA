<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();

            // Código único autoincremental con prefijo (ej: LOTE-2026-0001)
            $table->string('codigo_lote')->unique();

            // Operador que registró el lote
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete(); // No borrar usuario con lotes asociados

            $table->enum('estado_lote', ['Pendiente', 'Aprobado', 'Rechazado'])
                ->default('Pendiente');

            $table->unsignedInteger('total_frutas')->default(0);
            $table->unsignedInteger('total_podridas')->default(0);

            // Calculado: (total_podridas / total_frutas) * 100
            $table->decimal('porcentaje_desperdicio', 5, 2)->default(0.00);

            $table->timestamps();

            // Índice para búsquedas frecuentes por estado
            $table->index('estado_lote');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};