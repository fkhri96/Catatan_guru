<?php

namespace App\Http\Controllers\murid;


use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\TugasSiswa;

class MuridController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $tugasTerbaru = TugasSiswa::where('user_id', $user->id)
                            ->with('tugas')
                            ->latest()
                            ->first();

        return view('siswa.dashboard', [
            'title'        => 'Dashboard',
            'menuAktif'    => 'dashboard',
            'tugasTerbaru' => $tugasTerbaru,
        ]);
    }

    public function dataTugas()
    {
        $user = Auth::user();

        $tugasSiswa = TugasSiswa::where('user_id', $user->id)
                        ->with('tugas')
                        ->get();

        return view('siswa.tugas.index', [
            'title'       => 'Data Tugas',
            'menuAktif'   => 'tugas',
            'tugasSiswa'  => $tugasSiswa,
        ]);
    }

    public function dataAkun()
    {
        $user = Auth::user();

        return view('siswa.akun.index', [
            'title'      => 'Data Akun',
            'menuAktif'  => 'akun',
            'user'       => $user,
        ]);
    }
}
