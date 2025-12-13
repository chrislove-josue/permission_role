<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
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
                'role'  => 'superadmin',
            ],
            [
                'name'  => 'Admin Principal',
                'email' => 'admin@kingpush.com',
                'role'  => 'admin',
            ],
            [
                'name'  => 'Client Démo',
                'email' => 'client@kingpush.com',
                'role'  => 'client',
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

            // Attribution propre du rôle
            if (! $user->hasRole($data['role'])) {
                $user->assignRole($data['role']);
            }
        }
    }
}
