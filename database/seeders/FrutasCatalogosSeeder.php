<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FrutasCatalogosSeeder extends Seeder
{
    /**
     * Frutas alineadas con el dataset de entrenamiento:
     *   freshapples / rottenapples / unripe_apple   → Manzana
     *   freshoranges / rottenoranges / unripe_orange → Naranja
     *   freshbanana / rottenbanana / unripe_banana   → Plátano
     *
     * Precios referenciales de mercado Piura 2026 (S/. por kg).
     */
    public function run(): void
    {
        $now = Carbon::now();

        $frutas = [
            // ── Manzana ───────────────────────────────────────────
            [
                'nombre_fruta'                => 'Manzana',
                'variedad'                    => 'Red Delicious',
                'precio_promedio_kilo'        => 4.50,   // S/. por kg
                'peso_promedio_unidad_gramos' => 182.00, // ~182g por unidad
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],
            [
                'nombre_fruta'                => 'Manzana',
                'variedad'                    => 'Verde',
                'precio_promedio_kilo'        => 3.80,
                'peso_promedio_unidad_gramos' => 160.00,
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],

            // ── Naranja ───────────────────────────────────────────
            [
                'nombre_fruta'                => 'Naranja',
                'variedad'                    => 'Valencia',
                'precio_promedio_kilo'        => 2.20,   // S/. por kg
                'peso_promedio_unidad_gramos' => 200.00, // ~200g por unidad
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],
            [
                'nombre_fruta'                => 'Naranja',
                'variedad'                    => 'Navel',
                'precio_promedio_kilo'        => 2.80,
                'peso_promedio_unidad_gramos' => 220.00,
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],

            // ── Plátano ───────────────────────────────────────────
            [
                'nombre_fruta'                => 'Plátano',
                'variedad'                    => 'Isla',
                'precio_promedio_kilo'        => 1.50,   // S/. por kg
                'peso_promedio_unidad_gramos' => 120.00, // ~120g por unidad
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],
            [
                'nombre_fruta'                => 'Plátano',
                'variedad'                    => 'Orgánico',
                'precio_promedio_kilo'        => 1.80,
                'peso_promedio_unidad_gramos' => 130.00,
                'activo'                      => true,
                'created_at'                  => $now,
                'updated_at'                  => $now,
            ],
        ];

        DB::table('frutas_catalogos')->insert($frutas);

        $this->command->info('Catálogo actualizado con frutas del dataset:');
        $this->command->info('Manzana (Red Delicious, Verde)');
        $this->command->info('Naranja (Valencia, Navel)');
        $this->command->info('Plátano (Isla, Orgánico)');
    }
}