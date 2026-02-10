<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    
    protected $fillable = [
        'nama_mapel',
        'kode_mapel', // Tambah jika ada
        'deskripsi',  // Tambah jika ada
    ];

    /**
     * Relasi ke MataPelajaranKelas
     * Satu mata pelajaran bisa punya banyak MataPelajaranKelas
     */
    public function mataPelajaranKelas(): HasMany
    {
        return $this->hasMany(MataPelajaranKelas::class, 'mata_pelajaran_id');
    }
    
    /**
     * Relasi ke JadwalDetail (melalui MataPelajaranKelas)
     * Ini relasi hasManyThrough
     */
    public function jadwalDetails()
    {
        return $this->hasManyThrough(
            JadwalDetail::class,           // Model target
            MataPelajaranKelas::class,     // Model perantara
            'mata_pelajaran_id',           // Foreign key di MataPelajaranKelas
            'mata_pelajaran_kelas_id',     // Foreign key di JadwalDetail
            'id',                          // Local key di MataPelajaran
            'id'                           // Local key di MataPelajaranKelas
        );
    }
    
    /**
     * Accessor untuk jumlah kelas yang mengajar mata pelajaran ini
     */
    public function getJumlahKelasAttribute()
    {
        return $this->mataPelajaranKelas()->count();
    }
    
    /**
     * Accessor untuk daftar kelas
     */
    public function getDaftarKelasAttribute()
    {
        return $this->mataPelajaranKelas->map(function ($mpk) {
            return $mpk->kelas->nama_kelas ?? 'N/A';
        })->implode(', ');
    }
}