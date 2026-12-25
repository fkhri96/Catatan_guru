<?php

namespace App\Http\Controllers;

use App\Models\JadwalDetail;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\User;
use App\Services\PemantauMengajar;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(PemantauMengajar $pemantau)
    {
        $user = Auth::user();

        if ($user->role === 'Admin') {
            $hariIni = now()->startOfDay();
            $kelas = Kelas::withCount('murids')->orderBy('nama_kelas')->get();

            return view('dashboard.admin', [
                'menuAktif' => 'dashboard',
                'title' => 'Dashboard Admin',
                'user' => $user,
                'hariSekarang' => PemantauMengajar::namaHari($hariIni),
                'jumlahGuru' => User::where('role', 'Guru')->count(),
                'jumlahAdmin' => User::where('role', 'Admin')->count(),
                'jumlahMurid' => Murid::count(),
                'jumlahMapel' => MataPelajaran::count(),
                'kelas' => $kelas,
                'sesi' => $pemantau->sesi($hariIni),
                'absensiHariIni' => $pemantau->absensiPerKelas($kelas->pluck('id'), $hariIni, $hariIni),
                'kelasTanpaMurid' => $kelas->where('murids_count', 0)->values(),
                'kelasTanpaWali' => $kelas->filter(fn ($k) => blank($k->wali_kelas))->values(),
                'guruTanpaJadwal' => User::where('role', 'Guru')
                    ->whereNotIn('id', JadwalDetail::select('guru_id'))
                    ->orderBy('nama')
                    ->get(),
            ]);
        }

        if ($user->role === 'Guru') {
            return app(GuruController::class)->index($pemantau);
        }

        abort(403, 'Akses ditolak');
    }
}
