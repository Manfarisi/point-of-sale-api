<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Utama',
            'email'    => 'admin@pos.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Kasir Satu',
            'email'    => 'kasir1@pos.com',
            'password' => Hash::make('password123'),
            'role'     => 'kasir',
        ]);

        User::create([
            'name'     => 'Kasir Dua',
            'email'    => 'kasir2@pos.com',
            'password' => Hash::make('password123'),
            'role'     => 'kasir',
        ]);
    }
}