<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function pilihKelas()
    {
        $kelas = Kelas::withCount('murids')->orderBy('nama_kelas')->get();

        return view('guru.absensi.kelas', [
            'title' => 'Pilih Kelas Absensi',
            'menuAktif' => 'absensi',
            'kelas' => $kelas,
        ]);
    }

    public function form(Kelas $kelas)
    {
        $murids = $kelas->murids()->orderBy('nama')->get();
        $absensiHariIni = Absensi::where('kelas_id', $kelas->id)
            ->whereDate('tanggal', date('Y-m-d'))
            ->get()
            ->keyBy('murid_id');

        return view('guru.absensi.form', [
            'title' => 'Isi Absensi ' . $kelas->nama_kelas,
            'menuAktif' => 'absensi',
            'kelas' => $kelas,
            'murids' => $murids,
            'absensiHariIni' => $absensiHariIni,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'status' => 'required|array|min:1',
            'status.*' => 'required|in:hadir,izin,sakit,alpa',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:255',
        ], [
            'kelas_id.required' => 'Kelas wajib dipilih.',
            'kelas_id.exists' => 'Kelas tidak ditemukan.',
            'status.required' => 'Status kehadiran murid wajib diisi.',
            'status.min' => 'Minimal satu murid harus memiliki status kehadiran.',
            'status.*.required' => 'Pilih status kehadiran untuk setiap murid.',
            'status.*.in' => 'Status kehadiran hanya boleh Hadir, Izin, Sakit, atau Alpa.',
        ]);

        foreach ($validated['status'] as $murid_id => $status) {
            Absensi::updateOrCreate(
                [
                    'murid_id' => $murid_id,
                    'tanggal' => date('Y-m-d'),
                ],
                [
                    'kelas_id' => $validated['kelas_id'],
                    'guru_id' => Auth::id(),
                    'status' => $status,
                    'keterangan' => $request->input("keterangan.{$murid_id}"),
                ]
            );
        }

        return redirect()
            ->route('guru.absensi.kelas')
            ->with('success', 'Absensi harian berhasil disimpan.');
    }
}
