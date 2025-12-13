<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Rôles
        $superAdmin = Role::firstOrCreate(['name' => 'superadmin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $client     = Role::firstOrCreate(['name' => 'client']);

        // Permissions (exemples)
        $permissions = [
            'manage users',
            'manage roles',
            'view dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Attribution des permissions
        $superAdmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo(['view dashboard', 'manage users']);
        // client → permissions minimales (ou aucune)
    }
}
