<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    
    protected $table = 'jadwal'; // TAMBAHKAN INI
    
    protected $fillable = [
        'mapel_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    public function scopeOrderByWaktu($query)
    {
        return $query->orderBy('hari')->orderBy('jam_mulai');
    }
}