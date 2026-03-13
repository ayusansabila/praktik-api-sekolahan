<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
    'nis' => '1001',
    'nama' => 'Andi Saputra',
    'gender' => 'laki-laki',
    'tempat_lahir' => 'Yogyakarta',
    'tgl_lahir' => '2006-01-10',
    'email' => 'andi@gmail.com',
    'nama_ortu' => 'Bapak Andi',
    'alamat' => 'Bantul',
    'phone_number' => '08123456789',
    'kelas_id' => 1
]);

Siswa::create([
    'nis' => '1002',
    'nama' => 'Budi Santoso',
    'gender' => 'laki-laki',
    'tempat_lahir' => 'Sleman',
    'tgl_lahir' => '2006-02-12',
    'email' => 'budi@gmail.com',
    'nama_ortu' => 'Bapak Budi',
    'alamat' => 'Sleman',
    'phone_number' => '08123456788',
    'kelas_id' => 2
]);

Siswa::create([
    'nis' => '1003',
    'nama' => 'Citra Dewi',
    'gender' => 'perempuan',
    'tempat_lahir' => 'Kulon Progo',
    'tgl_lahir' => '2006-03-15',
    'email' => 'citra@gmail.com',
    'nama_ortu' => 'Ibu Citra',
    'alamat' => 'Kulon Progo',
    'phone_number' => '08123456787',
    'kelas_id' => 3
]);
    }
}