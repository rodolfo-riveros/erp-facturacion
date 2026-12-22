<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Datos iniciales de cada negocio nuevo. Se ejecuta al crear el tenant.
 */
class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Roles del documento de requerimientos. Los permisos finos se agregan por módulo.
        foreach (['dueno', 'administrador', 'cajero', 'mozo', 'cocina', 'almacenero'] as $rol) {
            Role::findOrCreate($rol, 'web');
        }
    }
}
