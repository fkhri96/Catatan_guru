<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanHarian extends Model
{
    protected $table = 'catatan_harian';
    
    protected $fillable = [
        'jadwal_detail_id',
        'tanggal',
        'materi',
        'keterangan',
        'kehadiran_siswa',
        'tugas'
    ];
    
    protected $casts = [
        'tanggal' => 'date',
        'kehadiran_siswa' => 'integer'
    ];
    
    // Relasi ke JadwalDetail
    public function jadwalDetail()
    {
        return $this->belongsTo(JadwalDetail::class);
    }
}