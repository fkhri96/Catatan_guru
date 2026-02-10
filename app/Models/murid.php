<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'murid';

    protected $fillable = [
        'kelas_id',
        'nama',
        'nis',
        'jenis_kelamin'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
    public function absensis()
    {
    return $this->hasMany(Absensi::class);
    }

}
