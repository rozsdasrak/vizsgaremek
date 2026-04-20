<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@dealr.hu',
                'password' => Hash::make('Admin123!'),
                'phone' => '+36301234567',
                'city' => 'Budapest',
                'role' => 'admin',
                'user_status' => 'active',
            ],
            [
                'username' => 'kovacs_janos',
                'email' => 'kovacs.janos@email.hu',
                'password' => Hash::make('Password123!'),
                'phone' => '+36302345678',
                'city' => 'Debrecen',
                'role' => 'user',
                'user_status' => 'active',
            ],
            [
                'username' => 'nagy_anna',
                'email' => 'nagy.anna@email.hu',
                'password' => Hash::make('Password123!'),
                'phone' => '+36303456789',
                'city' => 'Szeged',
                'role' => 'user',
                'user_status' => 'active',
            ],
            [
                'username' => 'szabo_peter',
                'email' => 'szabo.peter@email.hu',
                'password' => Hash::make('Password123!'),
                'phone' => '+36304567890',
                'city' => 'Pécs',
                'role' => 'user',
                'user_status' => 'active',
            ],
            [
                'username' => 'toth_eva',
                'email' => 'toth.eva@email.hu',
                'password' => Hash::make('Password123!'),
                'phone' => '+36305678901',
                'city' => 'Győr',
                'role' => 'user',
                'user_status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->insert([
                'username' => $user['username'],
                'email' => $user['email'],
                'password' => $user['password'],
                'phone' => $user['phone'],
                'city' => $user['city'],
                'role' => $user['role'],
                'user_status' => $user['user_status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
