<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas_siswa'; // Menghubungkan model dengan tabel yang Anda buat
    protected $guarded = ['id']; // Mencegah mass assignment pada kolom 'id'
}
