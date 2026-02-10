<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Murid;
use Carbon\Carbon;
use App\Models\Absensi;
use App\Models\JadwalDetail;
use App\Models\CatatanHarian;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ================= ADMIN =================
        if ($user->role === 'Admin') {
            $kelas = Kelas::with('murids')
                ->withCount('murids')
                ->get();

            return view('dashboard.admin', [
                'menuAktif'   => 'dashboard',
                'title'       => 'Dashboard Admin',

                // Rekap user
                'jumlahUser'  => User::count(),
                'jumlahAdmin' => User::where('role', 'Admin')->count(),
                'jumlahGuru'  => User::where('role', 'Guru')->count(),

                // Rekap kelas & murid
                'jumlahKelas' => Kelas::count(),
                'jumlahMurid' => Murid::count(),

                // Data kelas + murid
                'kelas'       => $kelas,
            ]);
        }

        // ================= GURU =================
        if ($user->role === 'Guru') {
            // 1. Total Kelas
            $totalKelas = Kelas::count();
            
            // 2. Total Jadwal - TAMBAHKAN INI
            $totalJadwal = JadwalDetail::count();
            
            // 3. Jadwal Hari Ini - TAMBAHKAN INI
            $hariSekarang = Carbon::now()->translatedFormat('l');
            $jadwalHariIni = JadwalDetail::with('mataPelajaran')
                ->where('hari', $hariSekarang)
                ->orderBy('waktu_mulai')
                ->get();
            
            // 4. Absensi Hari Ini
            $absenHariIni = Absensi::whereDate('created_at', Carbon::today())->count();
            
            // 5. Catatan Hari Ini - TAMBAHKAN INI
            $catatanHariIni = CatatanHarian::whereDate('created_at', Carbon::today())->count();
            
            // 6. Absensi Terbaru
            $absensiTerbaru = Absensi::with(['murid', 'kelas'])
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.guru', [
                'menuAktif' => 'dashboard',
                'title'     => 'Dashboard Guru',
                
                // Data statistik - TAMBAHKAN SEMUA VARIABLE YANG DIBUTUHKAN
                'totalKelas' => $totalKelas,
                'totalJadwal' => $totalJadwal, // INI YANG DITAMBAHKAN
                'absenHariIni' => $absenHariIni,
                'catatanHariIni' => $catatanHariIni, // INI YANG DITAMBAHKAN
                'hariSekarang' => $hariSekarang, // INI YANG DITAMBAHKAN
                'jadwalHariIni' => $jadwalHariIni, // INI YANG DITAMBAHKAN
                'absensiTerbaru' => $absensiTerbaru,
            ]);
        }

        abort(403);
    }
}