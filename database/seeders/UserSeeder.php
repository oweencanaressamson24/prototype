<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@kms.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@kms.com',
                'role' => 'editor',
            ],
            [
                'name' => 'Viewer',
                'email' => 'viewer@kms.com',
                'role' => 'viewer',
            ],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => $defaultPassword,
                    'role' => $user['role'],
                ]
            );
        }
    }
}
