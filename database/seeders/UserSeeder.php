<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 akun Admin bawaan
        User::create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // Password default
            'role' => 'admin',
        ]);

        // (Opsional) Membuat 1 akun Guest bawaan untuk testing
        User::create([
            'name' => 'petani1',
            'email' => 'petani1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'guest',
        ]);
    }
}