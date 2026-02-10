<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'wali_kelas',
        'tahun_ajaran'
    ];

    // relasi ke murid
    public function murids()
    {
        return $this->hasMany(Murid::class, 'kelas_id');
    }

    // relasi ke absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class, 'kelas_id');
    }
}
