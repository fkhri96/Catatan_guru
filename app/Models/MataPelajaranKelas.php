<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaranKelas extends Model
{
    protected $table = 'mata_pelajaran_kelas';

    protected $fillable = [
        'mata_pelajaran_id',
        'kelas_id',
        'guru_id',
        'tahun_ajaran',
        'semester',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function jadwalDetails(): HasMany
    {
        return $this->hasMany(JadwalDetail::class, 'mata_pelajaran_kelas_id');
    }
}
