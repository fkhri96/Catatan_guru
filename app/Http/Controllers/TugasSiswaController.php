<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TugasSiswa; // <-- ini harus ada
use App\Models\Tugas;

class TugasSiswaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tugasSiswa = TugasSiswa::with('tugas')
            ->where('user_id', $user->id)
            ->get();

        return view('siswa.tugas.index', [
            'title' => 'Detail Tugas',
            'tugasSiswa' => $tugasSiswa
        ]);
    }
}
