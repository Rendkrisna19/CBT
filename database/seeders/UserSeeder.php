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
                'name' => 'Super Admin',
                'email' => 'superadmin@example.com',
                'role' => 'Superadmin',
            ],
            [
                'name' => 'Admin Umum',
                'email' => 'admin@example.com',
                'role' => 'Admin',
            ],
            [
                'name' => 'Akun Reset',
                'email' => 'akunreset@example.com',
                'role' => 'Akun reset',
            ],
            [
                'name' => 'Pembuat Soal',
                'email' => 'pembuatsoal@example.com',
                'role' => 'Pembuat soal',
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'), // default password
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}

