<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lotes', function (Blueprint $table) {
            // Nombre del proveedor o chacra de origen
            $table->string('proveedor_nombre')->nullable()->after('codigo_lote');

            // Contacto opcional (teléfono / RUC / dirección)
            $table->string('proveedor_contacto')->nullable()->after('proveedor_nombre');

            // Lugar de origen (distrito / caserío de Piura)
            $table->string('proveedor_procedencia')->nullable()->after('proveedor_contacto');

            // Notas libres del operador sobre el proveedor o la carga
            $table->text('proveedor_notas')->nullable()->after('proveedor_procedencia');

            $table->index('proveedor_nombre'); // Para filtrar por proveedor en reportes
        });
    }

    public function down(): void
    {
        Schema::table('lotes', function (Blueprint $table) {
            $table->dropIndex(['proveedor_nombre']);
            $table->dropColumn([
                'proveedor_nombre',
                'proveedor_contacto',
                'proveedor_procedencia',
                'proveedor_notas',
            ]);
        });
    }
};