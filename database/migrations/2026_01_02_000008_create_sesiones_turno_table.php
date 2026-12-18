<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_turno', function (Blueprint $table) {
            $table->id();

            // Operador que abrió el turno
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Turno del día
            $table->enum('turno', ['mañana', 'tarde', 'noche'])->default('mañana');

            // Momento de inicio y cierre del turno
            $table->timestamp('iniciado_en')->useCurrent();
            $table->timestamp('cerrado_en')->nullable();

            // Resumen calculado al cerrar
            $table->unsignedInteger('total_analisis')->default(0);
            $table->unsignedInteger('total_lotes')->default(0);
            $table->decimal('perdida_turno_soles', 10, 2)->default(0.00);

            // Notas del operador al cerrar el turno
            $table->text('observaciones')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'iniciado_en']);
            $table->index('turno');
        });

        // Agregar sesion_id a lotes (para agrupar lotes por turno)
        Schema::table('lotes', function (Blueprint $table) {
            $table->foreignId('sesion_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('sesiones_turno')
                  ->nullOnDelete(); // Si se borra la sesión, los lotes no se pierden
        });

        // Agregar sesion_id a historial_analisis (para filtrar por turno)
        Schema::table('historial_analisis', function (Blueprint $table) {
            $table->foreignId('sesion_id')
                  ->nullable()
                  ->after('lote_id')
                  ->constrained('sesiones_turno')
                  ->nullOnDelete();

            $table->index('sesion_id');
        });
    }

    public function down(): void
    {
        Schema::table('historial_analisis', function (Blueprint $table) {
            $table->dropForeign(['sesion_id']);
            $table->dropIndex(['sesion_id']);
            $table->dropColumn('sesion_id');
        });

        Schema::table('lotes', function (Blueprint $table) {
            $table->dropForeign(['sesion_id']);
            $table->dropColumn('sesion_id');
        });

        Schema::dropIfExists('sesiones_turno');
    }
};