<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Models\TugasSiswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        // Cek peran user. Jika Admin, tampilkan dashboard Admin.
        if ($user->role === 'Admin') {
            // Logika untuk Dashboard Admin
            $muridSudahDitugaskan = User::where('role', 'Murid')->has('tugasSiswa')->get();
            $muridBelumDitugaskan = User::where('role', 'Murid')->doesntHave('tugasSiswa')->get();

            return view('dashboard.admin', [
                "title" => "Dashboard Admin",
                "menuDashboard" => "active",
                "jumlahUser" => User::count(),
                "jumlahAdmin" => User::where('role', 'Admin')->count(),
                "jumlahMurid" => User::where('role', 'Murid')->count(),
                "jumlahDitugaskan" => $muridSudahDitugaskan->count(),
                "jumlahBelumDitugaskan" => $muridBelumDitugaskan->count(),
                "muridSudahDitugaskan" => $muridSudahDitugaskan,
                "muridBelumDitugaskan" => $muridBelumDitugaskan
            ]);
        }

        // Jika bukan Admin (misalnya, Murid), tampilkan dashboard Murid.
        if ($user->role === 'Murid') {
            // Logika untuk Dashboard Murid
            $tugasSudahDikerjakan = TugasSiswa::where('user_id', $user->id)
                                          ->where('status', 'selesai')
                                          ->with('tugas')
                                          ->get();

            $tugasBelumDikerjakan = TugasSiswa::where('user_id', $user->id)
                                          ->where('status', 'belum')
                                          ->with('tugas')
                                          ->get();

            return view('dashboard.murid', [
                'title' => 'Dashboard Siswa',
                'menuAktif' => 'dashboard',
                'tugasSudahDikerjakan' => $tugasSudahDikerjakan,
                'tugasBelumDikerjakan' => $tugasBelumDikerjakan,
            ]);
        }
    }

    public function dataTugasMurid()
    {
        $user = Auth::user();

        // Ambil tugas langsung yang dibuat oleh admin untuk murid ini
        $tugasLangsung = Tugas::where('user_id', $user->id)->get();

        // Ambil tugas dari tabel tugas_siswa
        $tugasSiswa = TugasSiswa::where('user_id', $user->id)->with('tugas')->get();

        // Gabungkan semua tugas menjadi satu koleksi
        $semuaTugas = collect();

        foreach ($tugasLangsung as $tugas) {
            $semuaTugas->push($tugas);
        }

        foreach ($tugasSiswa as $ts) {
            $semuaTugas->push($ts->tugas);
        }

        // Urutkan berdasarkan created_at
        $semuaTugas = $semuaTugas->unique('id')->sortByDesc('created_at');

        return view('siswa.tugas.index', [
            'title' => 'Detail Tugas',
            'menuAktif' => 'tugas',
            'user' => $user,
            'tugasTerbaru' => $semuaTugas->first(),
            'daftarTugas' => $semuaTugas
        ]);
    }
}
