<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class PemantauMengajar
{
    private const HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public static function namaHari(Carbon $tanggal): string
    {
        return self::HARI[$tanggal->dayOfWeekIso];
    }

    /**
     * Sesi mengajar pada satu tanggal, lengkap dengan status waktu, catatan, dan absensinya.
     */
    public function sesi(Carbon $tanggal, ?int $guruId = null): Collection
    {
        $jadwal = JadwalDetail::with([
                'guru',
                'mataPelajaranKelas.mataPelajaran',
                'mataPelajaranKelas.kelas' => fn ($q) => $q->withCount('murids'),
            ])
            ->when($guruId, fn ($q) => $q->where('guru_id', $guruId))
            ->where('hari', self::namaHari($tanggal))
            ->orderBy('waktu_mulai')
            ->get();

        $catatan = CatatanHarian::whereIn('jadwal_detail_id', $jadwal->pluck('id'))
            ->whereDate('tanggal', $tanggal)
            ->get()
            ->keyBy('jadwal_detail_id');

        $absensi = $this->absensiPerKelas(
            $jadwal->pluck('mataPelajaranKelas.kelas_id')->filter()->unique(),
            $tanggal,
            $tanggal
        );

        $sekarang = now();

        return $jadwal->map(function (JadwalDetail $j) use ($tanggal, $catatan, $absensi, $sekarang) {
            $kelas = $j->mataPelajaranKelas?->kelas;
            $mulai = $tanggal->copy()->setTimeFromTimeString($j->waktu_mulai->format('H:i'));
            $selesai = $tanggal->copy()->setTimeFromTimeString($j->waktu_selesai->format('H:i'));

            return (object) [
                'id' => $j->id,
                'mapel' => $j->mataPelajaranKelas?->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran',
                'kelas' => $kelas?->nama_kelas ?? '-',
                'kelasId' => $kelas?->id,
                'jumlahMurid' => $kelas?->murids_count ?? 0,
                'guru' => $j->guru?->nama ?? '-',
                'jamKe' => $j->jam_ke_mulai && $j->jam_ke_selesai ? "{$j->jam_ke_mulai}-{$j->jam_ke_selesai}" : null,
                'mulai' => $mulai,
                'selesai' => $selesai,
                'status' => match (true) {
                    $sekarang->lt($mulai) => 'nanti',
                    $sekarang->lt($selesai) => 'berlangsung',
                    default => 'selesai',
                },
                'catatan' => $catatan->get($j->id),
                'absensi' => $kelas ? $absensi->get($kelas->id) : null,
            ];
        });
    }

    /**
     * Sesi pada hari-hari sebelumnya yang belum punya catatan mengajar.
     */
    public function catatanTerlewat(int $guruId, int $jumlahHari = 7): Collection
    {
        $hariIni = now()->startOfDay();
        $jadwal = JadwalDetail::with(['mataPelajaranKelas.mataPelajaran', 'mataPelajaranKelas.kelas'])
            ->where('guru_id', $guruId)
            ->orderBy('waktu_mulai')
            ->get()
            ->groupBy('hari');

        $sudahAda = CatatanHarian::whereIn('jadwal_detail_id', $jadwal->flatten()->pluck('id'))
            ->whereDate('tanggal', '>=', $hariIni->copy()->subDays($jumlahHari))
            ->get()
            ->mapWithKeys(fn ($c) => [$c->jadwal_detail_id . '|' . $c->tanggal->toDateString() => true]);

        $terlewat = collect();
        for ($mundur = 1; $mundur <= $jumlahHari; $mundur++) {
            $tanggal = $hariIni->copy()->subDays($mundur);

            foreach ($jadwal->get(self::namaHari($tanggal), []) as $j) {
                // Jadwal yang baru dibuat setelah tanggal itu tidak dihitung terlewat
                if ($j->created_at && $j->created_at->startOfDay()->gt($tanggal)) {
                    continue;
                }
                if ($sudahAda->has($j->id . '|' . $tanggal->toDateString())) {
                    continue;
                }

                $terlewat->push((object) [
                    'id' => $j->id,
                    'tanggal' => $tanggal,
                    'mapel' => $j->mataPelajaranKelas?->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran',
                    'kelas' => $j->mataPelajaranKelas?->kelas?->nama_kelas ?? '-',
                    'jam' => $j->waktu_mulai->format('H:i'),
                ]);
            }
        }

        return $terlewat;
    }

    /**
     * Sesi terdekat setelah hari ini, dicari sampai satu minggu ke depan.
     */
    public function sesiBerikutnya(int $guruId): ?object
    {
        $jadwal = JadwalDetail::with(['mataPelajaranKelas.mataPelajaran', 'mataPelajaranKelas.kelas'])
            ->where('guru_id', $guruId)
            ->orderBy('waktu_mulai')
            ->get()
            ->groupBy('hari');

        for ($maju = 1; $maju <= 7; $maju++) {
            $tanggal = now()->startOfDay()->addDays($maju);
            $j = $jadwal->get(self::namaHari($tanggal))?->first();

            if ($j) {
                return (object) [
                    'tanggal' => $tanggal,
                    'jam' => $j->waktu_mulai->format('H:i'),
                    'mapel' => $j->mataPelajaranKelas?->mataPelajaran?->nama_mapel ?? 'Mata Pelajaran',
                    'kelas' => $j->mataPelajaranKelas?->kelas?->nama_kelas ?? '-',
                ];
            }
        }

        return null;
    }

    /**
     * Jumlah absensi per kelas dalam rentang tanggal, berindeks id kelas.
     */
    public function absensiPerKelas(iterable $kelasIds, Carbon $dari, Carbon $sampai): Collection
    {
        return Absensi::whereIn('kelas_id', collect($kelasIds))
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->selectRaw('kelas_id, COUNT(*) as tercatat')
            ->selectRaw("SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN status = 'alpa' THEN 1 ELSE 0 END) as alpa")
            ->groupBy('kelas_id')
            ->get()
            ->map(fn ($baris) => (object) [
                'kelasId' => (int) $baris->kelas_id,
                'tercatat' => (int) $baris->tercatat,
                'hadir' => (int) $baris->hadir,
                'alpa' => (int) $baris->alpa,
            ])
            ->keyBy('kelasId');
    }
}
