<?php

namespace App\Http\Controllers;

use App\Models\JadwalDetail;
use App\Services\PemantauMengajar;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    public function index(PemantauMengajar $pemantau)
    {
        $guruId = Auth::id();
        $sesi = $pemantau->sesi(now()->startOfDay(), $guruId);
        $fokus = $sesi->firstWhere('status', 'berlangsung') ?? $sesi->firstWhere('status', 'nanti');

        $kelasDiampu = JadwalDetail::with('mataPelajaranKelas.kelas')
            ->where('guru_id', $guruId)
            ->get()
            ->map(fn ($j) => $j->mataPelajaranKelas?->kelas)
            ->filter()
            ->unique('id')
            ->sortBy('nama_kelas')
            ->values();

        return view('dashboard.guru', [
            'title' => 'Dashboard Guru',
            'menuAktif' => 'dashboard',
            'user' => Auth::user(),
            'hariSekarang' => PemantauMengajar::namaHari(now()),
            'sesi' => $sesi,
            'fokus' => $fokus,
            'sesiBerikutnya' => $fokus ? null : $pemantau->sesiBerikutnya($guruId),
            'catatanTerlewat' => $pemantau->catatanTerlewat($guruId),
            'kelasDiampu' => $kelasDiampu,
            'kehadiranBulanIni' => $pemantau->absensiPerKelas($kelasDiampu->pluck('id'), now()->startOfMonth(), now()),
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
            'hariSekarang' => PemantauMengajar::namaHari(now()),
            'user' => Auth::user(),
        ]);
    }
}
