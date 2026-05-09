<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'author@kms.com'],
            [
                'name' => 'Author',
                'password' => Hash::make('password'),
                'role' => 'author',
            ]
        );

        Author::firstOrCreate([
            'user_id' => $user->id,
            'college_id' => 1,
            'rank_id' => 1,
        ]);
    }
}
