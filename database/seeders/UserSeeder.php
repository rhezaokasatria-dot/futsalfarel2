<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama dulu biar gak duplikat
        User::truncate();

        // Akun User/Pemain
        User::create([
            'name' => 'Farel Ardiansyah',
            'email' => 'farel@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Akun Admin
        User::create([
            'name' => 'Manager Juna',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
