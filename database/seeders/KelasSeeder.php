<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        Kelas::create([
            'kode_kelas' => 'KLS01',
            'nama_kelas' => 'X RPL'
        ]);

        Kelas::create([
            'kode_kelas' => 'KLS02',
            'nama_kelas' => 'XI RPL'
        ]);

        Kelas::create([
            'kode_kelas' => 'KLS03',
            'nama_kelas' => 'XII RPL'
        ]);
    }
}