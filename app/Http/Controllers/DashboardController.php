<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Murid;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'Admin') {
            $kelas = Kelas::withCount('murids')->orderBy('nama_kelas')->get();

            return view('dashboard.admin', [
                'menuAktif' => 'dashboard',
                'title' => 'Dashboard Admin',
                'jumlahUser' => User::count(),
                'jumlahAdmin' => User::where('role', 'Admin')->count(),
                'jumlahGuru' => User::where('role', 'Guru')->count(),
                'jumlahKelas' => Kelas::count(),
                'jumlahMurid' => Murid::count(),
                'kelas' => $kelas,
            ]);
        }

        if ($user->role === 'Guru') {
            return app(GuruController::class)->index();
        }

        abort(403, 'Akses ditolak');
    }
}
