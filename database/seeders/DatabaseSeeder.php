<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ConfiguracionSistema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FrutasCatalogosSeeder::class);

        
        $admin = User::firstOrCreate(
            ['email' => 'admin@frutas.com'],
            [
                'name'     => 'Administrador del Sistema',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'operador@frutas.com'],
            [
                'name'     => 'Operador Demo',
                'password' => Hash::make('operador123'),
                'role'     => 'operador',
            ]
        );

        if (ConfiguracionSistema::count() === 0) {
            ConfiguracionSistema::create([
                'umbral_rechazo_lote'  => 20,  // aqui nos rechazara el lote si mas del 20% esta podrido
                'dias_alerta_madurez'  => 3,   // esto nos alertara con 3 dias de anticipación
                'actualizado_por'      => $admin->id,
            ]);

        }
    }
}