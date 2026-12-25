<?php

namespace App\Http\Controllers;

use App\Exports\RekapAbsensiExport;
use App\Models\Kelas;
use App\Services\RekapAbsensi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class RekapAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $daftarKelas = Kelas::orderBy('nama_kelas')->get();
        $kelas = $daftarKelas->firstWhere('id', $request->integer('kelas_id')) ?? $daftarKelas->first();
        $urut = $request->query('urut') === 'kehadiran' ? 'kehadiran' : 'nama';

        return view('guru.absensi.rekap', [
            'title' => 'Rekap Absensi',
            'menuAktif' => 'rekap',
            'daftarKelas' => $daftarKelas,
            'daftarBulan' => collect(range(0, 11))->map(fn ($n) => now()->startOfMonth()->subMonths($n)),
            'urut' => $urut,
            'rekap' => $kelas ? new RekapAbsensi($kelas, $this->bulan($request), $urut) : null,
        ]);
    }

    public function excel(Request $request)
    {
        $kelas = Kelas::findOrFail($request->integer('kelas_id'));
        $rekap = new RekapAbsensi($kelas, $this->bulan($request));

        return Excel::download(
            new RekapAbsensiExport($rekap),
            'rekap-absensi-' . Str::slug($kelas->nama_kelas) . '-' . $rekap->bulan->format('Y-m') . '.xlsx'
        );
    }

    private function bulan(Request $request): Carbon
    {
        $bulan = (string) $request->query('bulan');

        return preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $bulan)
            ? Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay()
            : now()->startOfMonth();
    }
}
