<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    private const ROLES = [
        'Administrador' => ['catalogo', 'contenido', 'solicitudes', 'usuarios', 'configuracion'],
        'Editor' => ['catalogo', 'contenido'],
        'Comercial' => ['solicitudes'],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::ROLES as $name => $areas) {
            $role = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
            foreach ($areas as $area) {
                $role->givePermissionTo(Permission::firstOrCreate(['name' => "gestionar $area", 'guard_name' => 'web']));
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
