<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel'; // WAJIB supaya tidak jadi mapels

    protected $fillable = [
        'kode_mapel',
        'nama_mapel'
    ];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
}