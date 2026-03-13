<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'type' => 'admin',
            'username' => 'admin',
            'password' => Hash::make('qwe123')
        ]);

        User::create([
            'name' => 'Budi Guru',
            'email' => 'budi@gmail.com',
            'type' => 'guru',
            'username' => 'budi',
            'password' => Hash::make('qwe123')
        ]);
    }
}