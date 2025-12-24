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
            'name' => 'Admin',
            'email' => 'amirnugroho@gmail.com',
            'password' => Hash::make('amirnugroho@gmail.com'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Manajer',
            'email' => 'manajer@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'manajer',
        ]);
    }
}
