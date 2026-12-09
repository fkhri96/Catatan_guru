<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index()
    {
        $guruId = Auth::id();
        $hariIni = date('Y-m-d');
        $hariSekarang = $this->getHariIndo((int) date('N'));

        $totalJadwal = JadwalDetail::where('guru_id', $guruId)->count();

        $catatanHariIni = CatatanHarian::whereHas('jadwalDetail', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->whereDate('tanggal', $hariIni)
            ->count();

        $jadwalHariIni = JadwalDetail::with([
                'mataPelajaranKelas.mataPelajaran',
                'mataPelajaranKelas.kelas',
            ])
            ->where('guru_id', $guruId)
            ->where('hari', $hariSekarang)
            ->orderBy('waktu_mulai')
            ->get();

        $absenHariIni = Absensi::where('guru_id', $guruId)
            ->whereDate('tanggal', $hariIni)
            ->count();

        $absensiTerbaru = Absensi::with(['murid', 'kelas'])
            ->where('guru_id', $guruId)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.guru', [
            'title' => 'Dashboard Guru',
            'menuAktif' => 'dashboard',
            'user' => Auth::user(),
            'totalKelas' => Kelas::count(),
            'totalJadwal' => $totalJadwal,
            'catatanHariIni' => $catatanHariIni,
            'absenHariIni' => $absenHariIni,
            'absensiTerbaru' => $absensiTerbaru,
            'jadwalHariIni' => $jadwalHariIni,
            'hariSekarang' => $hariSekarang,
        ]);
    }

    public function jadwal()
    {
        $guruId = Auth::id();

        $jadwal = JadwalDetail::with([
                'mataPelajaranKelas.mataPelajaran',
                'mataPelajaranKelas.kelas',
            ])
            ->where('guru_id', $guruId)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('waktu_mulai')
            ->get();

        $jadwalPerHari = [];
        foreach ($jadwal as $item) {
            $jadwalPerHari[$item->hari][] = $item;
        }

        return view('guru.jadwal.index', [
            'title' => 'Jadwal Mengajar',
            'menuAktif' => 'jadwal',
            'jadwalPerHari' => $jadwalPerHari,
            'user' => Auth::user(),
        ]);
    }

    private function getHariIndo(int $dayNumber): string
    {
        $hari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        return $hari[$dayNumber] ?? 'Minggu';
    }
}
