<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
  public function pilihKelas()
    {
    $kelas = Kelas::all();

    return view('guru.absensi.kelas', [
        'title'      => 'Pilih Kelas Absensi',
        'menuAktif'  => 'absensi',
        'kelas'      => $kelas,
    ]);
    }

   public function form(Kelas $kelas)
    {
    return view('guru.absensi.form', [
        'title'     => 'Isi Absensi',
        'menuAktif' => 'absensi',
        'kelas'     => $kelas,
        'murids'    => $kelas->murids,
    ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'status' => 'required|array'
        ]);

        foreach ($request->status as $murid_id => $status) {
            Absensi::updateOrCreate(
                [
                    'murid_id' => $murid_id,
                    'tanggal' => date('Y-m-d'),
                ],
                [
                    'kelas_id' => $request->kelas_id,
                    'guru_id' => Auth::id(),
                    'status' => $status,
                    'keterangan' => $request->keterangan[$murid_id] ?? null,
                ]
            );
        }

        return redirect()
            ->route('guru.absensi.kelas')
            ->with('success', 'Absensi berhasil disimpan');
    }
}
