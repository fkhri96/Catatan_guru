<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class RekapAbsensi
{
    public const STATUS = ['hadir', 'izin', 'sakit', 'alpa'];

    public readonly Collection $baris;

    public readonly int $hariTercatat;

    public readonly array $total;

    public function __construct(
        public readonly Kelas $kelas,
        public readonly Carbon $bulan,
        string $urut = 'nama',
    ) {
        $absensi = Absensi::where('kelas_id', $kelas->id)
            ->whereDate('tanggal', '>=', $bulan->copy()->startOfMonth())
            ->whereDate('tanggal', '<=', $bulan->copy()->endOfMonth())
            ->get(['murid_id', 'tanggal', 'status']);

        $this->hariTercatat = $absensi->pluck('tanggal')->unique()->count();
        $this->total = $this->hitung($absensi);

        $perMurid = $absensi->groupBy('murid_id');
        $baris = $kelas->murids()->orderBy('nama')->get()->map(function ($murid) use ($perMurid) {
            $jumlah = $this->hitung($perMurid->get($murid->id, collect()));

            return (object) [
                'nama' => $murid->nama,
                'nis' => $murid->nis,
                'jumlah' => $jumlah,
                'persen' => $this->persen($jumlah),
            ];
        });

        // Murid tanpa data ditaruh paling bawah, bukan dianggap 0 persen
        $this->baris = $urut === 'kehadiran'
            ? $baris->sortBy(fn ($b) => $b->persen ?? 101)->values()
            : $baris;
    }

    public function persenKelas(): ?int
    {
        return $this->persen($this->total);
    }

    public function namaBulan(): string
    {
        return $this->bulan->copy()->locale('id')->translatedFormat('F Y');
    }

    private function hitung(Collection $absensi): array
    {
        $jumlah = $absensi->countBy('status');

        return collect(self::STATUS)->mapWithKeys(fn ($s) => [$s => $jumlah->get($s, 0)])->all();
    }

    private function persen(array $jumlah): ?int
    {
        $semua = array_sum($jumlah);

        return $semua > 0 ? (int) round($jumlah['hadir'] / $semua * 100) : null;
    }
}
