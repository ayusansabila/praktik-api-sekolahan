<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
        Mapel::create([
            'kode_mapel' => 'MPL01',
            'nama_mapel' => 'Matematika'
        ]);

        Mapel::create([
            'kode_mapel' => 'MPL02',
            'nama_mapel' => 'Pemrograman Web'
        ]);

        Mapel::create([
            'kode_mapel' => 'MPL03',
            'nama_mapel' => 'Basis Data'
        ]);
    }
}