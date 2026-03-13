<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        Jadwal::create([
            'kelas_id' => 1,
            'mapel_id' => 1,
            'guru_id' => 1,
            'hari' => 'Senin',
            'jam_pelajaran' => '08:00 - 10:00'
        ]);

        Jadwal::create([
            'kelas_id' => 1,
            'mapel_id' => 2,
            'guru_id' => 1,
            'hari' => 'Selasa',
            'jam_pelajaran' => '10:00 - 12:00'
        ]);

        Jadwal::create([
            'kelas_id' => 1,
            'mapel_id' => 3,
            'guru_id' => 1,
            'hari' => 'Rabu',
            'jam_pelajaran' => '13:00 - 15:00'
        ]);
    }
}