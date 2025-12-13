<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 🔑 Définition des permissions
        $permissions = [
            'media',
            'accueil',
            'chorale',
            'rhapsodie',
            'gestion partenariat',
            'manage users',
            'manage roles',
            'manage permissions',
            'manage members',      // pour les leaders
            'manage finances',     // gestion financière pour PST
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 🏷 Définition des rôles
        $roles = [
            'super admin',
            'pst group',
            'pst sous group',
            'pst local',
            'leader',
            'technical',
            'staff',
            'king',   // membres créant leur compte
        ];

        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            switch ($roleName) {
                case 'super admin':
                    $role->givePermissionTo(Permission::all());
                    break;

                case 'pst group':
                    $role->givePermissionTo([
                        'media',
                        'accueil',
                        'chorale',
                        'rhapsodie',
                        'gestion partenariat',
                        'manage users',
                        'manage roles',
                        'manage permissions',
                        'manage finances',
                    ]);
                    break;

                case 'pst sous group':
                    $role->givePermissionTo([
                        'accueil',
                        'chorale',
                        'rhapsodie',
                        'manage users',
                        'manage finances',
                    ]);
                    break;

                case 'pst local':
                    $role->givePermissionTo([
                        'media',
                        'accueil',
                        'chorale',
                        'rhapsodie',
                        'gestion partenariat',
                        'manage users',
                        'manage finances',
                    ]);
                    break;

                case 'leader':
                    $role->givePermissionTo([
                        'manage members',
                        'media',
                        'accueil',
                        'chorale',
                    ]);
                    break;

                case 'technical':
                    $role->givePermissionTo(['media']);
                    break;

                case 'staff':
                    $role->givePermissionTo(['media', 'gestion partenariat']);
                    break;

                case 'king':
                     $role->givePermissionTo(['media', 'gestion partenariat']);
                    // rôle par défaut pour les membres auto-inscrits, sans permissions spécifiques
                    break;
            }
        }
    }
}
