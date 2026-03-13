<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru'; // ini yang penting

    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'tempat_lahir',
        'tgl_lahir',
        'gender',
        'phone_number',
        'email',
        'alamat',
        'pendidikan'
    ];
}