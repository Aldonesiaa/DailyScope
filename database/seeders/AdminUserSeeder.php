<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@dailyscope.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'birthday' => '1990-01-01',
            'gender' => 'Laki-laki',
        ]);

        // Create some demo users
        User::factory(10)->create();
    }
}
