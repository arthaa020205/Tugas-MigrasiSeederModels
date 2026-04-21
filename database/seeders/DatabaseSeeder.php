<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['npm' => 1234567890],
            [
                'username' => 'admin',
                'first_name' => 'Admin',
                'last_name' => 'System',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password123'),
            ]
        );
    }
}