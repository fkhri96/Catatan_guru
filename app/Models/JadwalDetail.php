<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalDetail extends Model
{
    protected $table = 'jadwal_details';
    
    protected $fillable = [
        'guru_id',
        'mata_pelajaran_kelas_id', 
        'hari',
        'waktu_mulai',    
        'waktu_selesai',  
        'jam_ke_mulai',
        'jam_ke_selesai',
        'is_aktif',
        'keterangan'
    ];
    
    protected $casts = [
        'waktu_mulai' => 'datetime:H:i',      
        'waktu_selesai' => 'datetime:H:i',       
        'is_aktif' => 'boolean'
    ];
    
    // Accessor untuk kompatibilitas
    public function getJamMulaiAttribute()
    {
        return $this->waktu_mulai;
    }
    
    public function getJamSelesaiAttribute()
    {
        return $this->waktu_selesai;
    }
    
    // Mutator untuk kompatibilitas
    public function setJamMulaiAttribute($value)
    {
        $this->attributes['waktu_mulai'] = $value;
    }
    
    public function setJamSelesaiAttribute($value)
    {
        $this->attributes['waktu_selesai'] = $value;
    }
    
    // Relasi ke Guru (User)
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }
    
    // Relasi ke MataPelajaranKelas - PERBAIKAN!
    public function mataPelajaranKelas()
    {
        // BENAR: refer ke model MataPelajaranKelas
        return $this->belongsTo(MataPelajaranKelas::class, 'mata_pelajaran_kelas_id');
    }
    
    // Relasi ke CatatanHarian
    public function catatanHarian()
    {
        return $this->hasMany(CatatanHarian::class);
    }
    
    // Helper method untuk akses nested data (optional)
    public function getMataPelajaranAttribute()
    {
        return $this->mataPelajaranKelas->mataPelajaran ?? null;
    }
    
    public function getKelasAttribute()
    {
        return $this->mataPelajaranKelas->kelas ?? null;
    }
}