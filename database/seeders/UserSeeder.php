<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'  => 'Super Admin',
                'email' => 'superadmin@kingpush.com',
                'role'  => 'super admin',
            ],
            [
                'name'  => 'PST Groupe',
                'email' => 'pstgroup@kingpush.com',
                'role'  => 'pst group',
            ],
            [
                'name'  => 'PST Sous Groupe',
                'email' => 'pstsubgroup@kingpush.com',
                'role'  => 'pst sous group',
            ],
            [
                'name'  => 'PST Local',
                'email' => 'pstlocal@kingpush.com',
                'role'  => 'pst local',
            ],
            [
                'name'  => 'Leader Démo',
                'email' => 'leader@kingpush.com',
                'role'  => 'leader',
            ],
            [
                'name'  => 'Staff Démo',
                'email' => 'staff@kingpush.com',
                'role'  => 'staff',
            ],
            [
                'name'  => 'Technical Démo',
                'email' => 'technical@kingpush.com',
                'role'  => 'technical',
            ],
            
            [
                'name'  => 'Membre par défaut',
                'email' => 'king@kingpush.com',
                'role'  => 'king',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['name'],
                    'password' => Hash::make('password'),
                ]
            );

            // Attribution du rôle si non présent
            if (! $user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}
