<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Services\PemantauMengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function pilihKelas(PemantauMengajar $pemantau)
    {
        $hariIni = now()->startOfDay();
        $kelasTerjadwal = $pemantau->sesi($hariIni, Auth::id())->pluck('kelasId')->filter()->unique();

        // Kelas yang diajar hari ini naik ke atas karena itu yang paling sering dicari
        $kelas = Kelas::withCount('murids')->orderBy('nama_kelas')->get()
            ->sortByDesc(fn ($k) => $kelasTerjadwal->contains($k->id))
            ->values();

        return view('guru.absensi.kelas', [
            'title' => 'Pilih Kelas Absensi',
            'menuAktif' => 'absensi',
            'kelas' => $kelas,
            'kelasTerjadwal' => $kelasTerjadwal,
            'absensiHariIni' => $pemantau->absensiPerKelas($kelas->pluck('id'), $hariIni, $hariIni),
        ]);
    }

    public function form(Kelas $kelas)
    {
        $murids = $kelas->murids()->orderBy('nama')->get();
        $absensiHariIni = Absensi::with('guru')
            ->where('kelas_id', $kelas->id)
            ->whereDate('tanggal', now()->toDateString())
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
            'keterangan.*.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        $kelas = Kelas::findOrFail($validated['kelas_id']);

        // Hanya murid yang memang terdaftar di kelas ini yang boleh disimpan
        $status = array_intersect_key(
            $validated['status'],
            $kelas->murids()->pluck('id', 'id')->all()
        );

        DB::transaction(function () use ($status, $kelas, $request) {
            foreach ($status as $muridId => $nilai) {
                Absensi::updateOrCreate(
                    [
                        'murid_id' => $muridId,
                        'tanggal' => now()->toDateString(),
                    ],
                    [
                        'kelas_id' => $kelas->id,
                        'guru_id' => Auth::id(),
                        'status' => $nilai,
                        'keterangan' => $request->input("keterangan.{$muridId}"),
                    ]
                );
            }
        });

        $hadir = count(array_keys($status, 'hadir', true));

        return redirect()
            ->route('guru.absensi.kelas')
            ->with('success', "Absensi {$kelas->nama_kelas} tersimpan: {$hadir} dari " . count($status) . ' siswa hadir.');
    }
}
