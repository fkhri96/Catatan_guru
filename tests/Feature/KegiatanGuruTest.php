<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\MataPelajaranKelas;
use App\Models\Murid;
use App\Models\User;
use App\Services\RekapAbsensi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class KegiatanGuruTest extends TestCase
{
    use RefreshDatabase;

    private User $guru;

    private Kelas $kelas;

    private JadwalDetail $jadwal;

    protected function setUp(): void
    {
        parent::setUp();

        // Senin, 7 Desember 2026 pukul 06.30 WIB (masih Minggu menurut UTC)
        $this->travelTo(Carbon::parse('2026-12-07 06:30', 'Asia/Jakarta'));

        $this->guru = User::create(['nama' => 'Guru Uji', 'email' => 'guru@uji.test', 'role' => 'Guru', 'password' => 'sandi-uji-123']);
        $this->kelas = Kelas::create(['nama_kelas' => 'X Uji', 'tahun_ajaran' => '2026/2027']);
        $mapel = MataPelajaran::create(['nama_mapel' => 'Informatika']);
        $mpk = MataPelajaranKelas::create(['mata_pelajaran_id' => $mapel->id, 'kelas_id' => $this->kelas->id, 'guru_id' => $this->guru->id]);
        $this->jadwal = JadwalDetail::create([
            'guru_id' => $this->guru->id, 'mata_pelajaran_kelas_id' => $mpk->id,
            'hari' => 'Senin', 'waktu_mulai' => '07:00', 'waktu_selesai' => '08:30',
        ]);
    }

    private function murid(string $nama, string $nis, ?Kelas $kelas = null): Murid
    {
        return Murid::create(['kelas_id' => ($kelas ?? $this->kelas)->id, 'nama' => $nama, 'nis' => $nis, 'jenis_kelamin' => 'L']);
    }

    public function test_status_sesi_mengikuti_jam_sekolah(): void
    {
        $this->actingAs($this->guru);

        $this->get('/guru/dashboard')->assertOk()->assertSee('Selamat pagi')->assertSee('Sesi berikutnya, mulai 07.00');

        $this->travelTo(Carbon::parse('2026-12-07 07:30', 'Asia/Jakarta'));
        $this->get('/guru/dashboard')->assertSee('Sedang berlangsung, sisa 60 menit');

        $this->travelTo(Carbon::parse('2026-12-07 09:00', 'Asia/Jakarta'));
        $this->get('/guru/dashboard')->assertSee('Semua sesi hari ini sudah selesai')->assertSee('1 belum lengkap');
    }

    public function test_catatan_terlewat_hilang_setelah_diisi(): void
    {
        $this->actingAs($this->guru);
        $this->travelTo(Carbon::parse('2026-12-09 10:00', 'Asia/Jakarta'));

        $this->get('/guru/dashboard')->assertSee('tanggal=2026-12-07', false);

        CatatanHarian::create(['jadwal_detail_id' => $this->jadwal->id, 'tanggal' => '2026-12-07', 'materi' => 'Subnetting']);
        $this->get('/guru/dashboard')->assertDontSee('tanggal=2026-12-07', false)->assertSee('Tidak ada yang terlewat');
    }

    public function test_absensi_pagi_tersimpan_di_tanggal_hari_itu(): void
    {
        $murid = $this->murid('Aditya', '1');
        $kelasLain = Kelas::create(['nama_kelas' => 'XI Uji', 'tahun_ajaran' => '2026/2027']);
        $orangLain = $this->murid('Bagus', '2', $kelasLain);

        $this->actingAs($this->guru)->post('/guru/absensi', [
            'kelas_id' => $this->kelas->id,
            'status' => [$murid->id => 'sakit', $orangLain->id => 'alpa'],
            'keterangan' => [$murid->id => 'Demam'],
        ])->assertRedirect(route('guru.absensi.kelas'))->assertSessionHas('success', 'Absensi X Uji tersimpan: 0 dari 1 siswa hadir.');

        $absensi = Absensi::sole();
        $this->assertSame($murid->id, (int) $absensi->murid_id);
        $this->assertSame('2026-12-07', Carbon::parse($absensi->tanggal)->toDateString());
        $this->assertSame('Demam', $absensi->keterangan);
    }

    public function test_rekap_menghitung_per_murid_dan_per_bulan(): void
    {
        $a = $this->murid('Aditya', '1');
        $b = $this->murid('Bagus', '2');
        $this->murid('Citra', '3');
        $isi = fn ($m, $tgl, $status) => Absensi::create(['kelas_id' => $this->kelas->id, 'murid_id' => $m->id, 'guru_id' => $this->guru->id, 'tanggal' => $tgl, 'status' => $status]);
        $isi($a, '2026-12-01', 'hadir');
        $isi($a, '2026-12-02', 'hadir');
        $isi($b, '2026-12-01', 'hadir');
        $isi($b, '2026-12-02', 'alpa');
        $isi($b, '2026-11-30', 'alpa');

        $rekap = new RekapAbsensi($this->kelas, Carbon::parse('2026-12-01'), 'kehadiran');

        $this->assertSame(2, $rekap->hariTercatat);
        $this->assertSame(75, $rekap->persenKelas());
        $this->assertSame(['Bagus', 'Aditya', 'Citra'], $rekap->baris->pluck('nama')->all());
        $this->assertSame([50, 100, null], $rekap->baris->pluck('persen')->all());
        $this->assertSame(1, $rekap->baris[0]->jumlah['alpa']);

        $this->actingAs($this->guru)->get("/guru/absensi/rekap?kelas_id={$this->kelas->id}&bulan=2026-12")
            ->assertOk()->assertSee('Desember 2026, 2 hari tercatat');
        $this->get("/guru/absensi/rekap/excel?kelas_id={$this->kelas->id}&bulan=2026-12")
            ->assertOk()->assertDownload('rekap-absensi-x-uji-2026-12.xlsx');
    }

    public function test_rekap_tertutup_untuk_admin_dan_tamu(): void
    {
        $this->get('/guru/absensi/rekap')->assertRedirect('/login');

        $admin = User::create(['nama' => 'Admin Uji', 'email' => 'admin@uji.test', 'role' => 'Admin', 'password' => 'sandi-uji-123']);
        $this->actingAs($admin)->get('/guru/absensi/rekap')->assertForbidden();
        $this->get('/dashboard')->assertOk()->assertSee('Kegiatan mengajar hari ini')->assertSee('Belum punya murid');
    }
}
