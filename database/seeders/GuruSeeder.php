<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        Guru::create([
            'user_id' => 1,
            'nip' => '1234567890',
            'nama' => 'Budi Santoso',
            'tempat_lahir' => 'Jakarta',
            'tgl_lahir' => '1980-01-01',
            'gender' => 'laki-laki',
            'phone_number' => '081234567890',
            'email' => 'budi@example.com',
            'alamat' => 'Jl. Merdeka',
            'pendidikan' => 'S1'
        ]);
    }
}