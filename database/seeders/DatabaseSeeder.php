<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

/**
 * Base central. En desarrollo crea un negocio de prueba accesible en
 * http://polleria-demo.localhost:8000
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal() || Tenant::where('ruc', '20000000001')->exists()) {
            return;
        }

        $tenant = Tenant::create([
            'id' => 'polleria-demo',
            'ruc' => '20000000001',
            'razon_social' => 'Pollería Demo S.A.C.',
            'plantilla' => 'polleria',
        ]);

        $tenant->domains()->create(['domain' => 'polleria-demo.localhost']);

        $tenant->run(function () {
            $dueno = \App\Models\User::create([
                'name' => 'Dueño Demo',
                'email' => 'dueno@demo.test',
                'password' => 'password',
                'pin' => '1234',
            ]);
            $dueno->assignRole('dueno');
        });
    }
}
