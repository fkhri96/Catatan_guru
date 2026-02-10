<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use App\Models\MataPelajaranKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    // Dashboard Guru
    public function index()
    {
        $guruId = Auth::id();
        $hariIni = date('Y-m-d');
        
        // Hitung jadwal total
        $totalJadwal = JadwalDetail::where('guru_id', $guruId)->count();
        
        // Hitung catatan hari ini
        $catatanHariIni = CatatanHarian::whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->whereDate('tanggal', $hariIni)
            ->count();
        
        // Jadwal hari ini berdasarkan hari
        $hariSekarang = $this->getHariIndo(date('N')); // 1=Senin, 7=Minggu
        $jadwalHariIni = JadwalDetail::with('mataPelajaranKelas')
            ->where('guru_id', $guruId)
            ->where('hari', $hariSekarang)
            ->orderBy('waktu_mulai')
            ->get();

        return view('dashboard.guru', [
            'title' => 'Dashboard Guru',
            'menuAktif' => 'dashboard',
            'user' => Auth::user(),
            
            'totalKelas' => Kelas::count(),
            'totalJadwal' => $totalJadwal,
            'catatanHariIni' => $catatanHariIni,
            
            'absenHariIni' => Absensi::where('guru_id', $guruId)
                ->whereDate('tanggal', $hariIni)
                ->count(),

            'absensiTerbaru' => Absensi::with('murid', 'kelas')
                ->where('guru_id', $guruId)
                ->orderBy('tanggal', 'desc')
                ->limit(5)
                ->get(),
                
            'jadwalHariIni' => $jadwalHariIni,
            'hariSekarang' => $hariSekarang
        ]);
    }
    
    // Halaman Jadwal Guru
    public function jadwal()
    {
        $guruId = Auth::id();
        
        $jadwal = JadwalDetail::with('mataPelajaranKelas')
            ->where('guru_id', $guruId)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('waktu_mulai')
            ->get();
            
        // Group by hari
        $jadwalPerHari = [];
        foreach ($jadwal as $item) {
            $jadwalPerHari[$item->hari][] = $item;
        }

        return view('guru.jadwal', [
            'title' => 'Jadwal Mengajar',
            'menuAktif' => 'jadwal',
            'jadwalPerHari' => $jadwalPerHari,
            'user' => Auth::user()
        ]);
    }
    
    // Helper: Konversi angka hari ke nama hari Indonesia
    private function getHariIndo($dayNumber)
    {
        $hari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];
        return $hari[$dayNumber] ?? 'Minggu';
    }
}