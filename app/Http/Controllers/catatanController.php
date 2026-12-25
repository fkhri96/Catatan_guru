<?php

namespace App\Http\Controllers;

use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use App\Services\PemantauMengajar;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class CatatanController extends Controller
{
    public function index(Request $request)
    {
        $guruId = Auth::id();
        $search = trim((string) $request->query('q', ''));

        $query = CatatanHarian::with([
                'jadwalDetail.mataPelajaranKelas.mataPelajaran',
                'jadwalDetail.mataPelajaranKelas.kelas',
            ])
            ->whereHas('jadwalDetail', function ($q) use ($guruId) {
                $q->where('guru_id', $guruId);
            });

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('materi', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhere('tugas', 'like', "%{$search}%");
            });
        }

        $catatan = $query
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('guru.catatan.index', [
            'title' => 'Catatan Harian',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'search' => $search,
            'user' => Auth::user(),
        ]);
    }

    public function create(Request $request, PemantauMengajar $pemantau, $jadwal_id = null)
    {
        $guruId = Auth::id();
        $tanggal = $this->tanggalDiminta($request);

        $jadwal = JadwalDetail::with([
                'mataPelajaranKelas.mataPelajaran',
                'mataPelajaranKelas.kelas',
            ])
            ->where('guru_id', $guruId)
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('waktu_mulai')
            ->get();

        $selectedJadwal = null;
        if ($jadwal_id) {
            $selectedJadwal = JadwalDetail::with([
                    'mataPelajaranKelas.mataPelajaran',
                    'mataPelajaranKelas.kelas',
                ])
                ->where('id', $jadwal_id)
                ->where('guru_id', $guruId)
                ->first();

            if (!$selectedJadwal) {
                return redirect()->route('guru.catatan.create')
                    ->with('error', 'Jadwal tidak ditemukan atau bukan milik akun Anda.');
            }
        }

        $kelasId = $selectedJadwal?->mataPelajaranKelas?->kelas_id;

        return view('guru.catatan.create', [
            'title' => 'Tambah Catatan',
            'menuAktif' => 'catatan',
            'jadwal' => $jadwal,
            'selectedJadwal' => $selectedJadwal,
            'tanggal' => $tanggal,
            'absensiKelas' => $kelasId
                ? $pemantau->absensiPerKelas([$kelasId], $tanggal, $tanggal)->first()
                : null,
            'user' => Auth::user(),
        ]);
    }

    /**
     * Tanggal dari tautan "catatan yang terlewat"; selain tanggal lampau yang sah dianggap hari ini.
     */
    private function tanggalDiminta(Request $request): Carbon
    {
        $hariIni = now()->startOfDay();
        $teks = (string) $request->query('tanggal');

        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $teks, $bagian) || !checkdate((int) $bagian[2], (int) $bagian[3], (int) $bagian[1])) {
            return $hariIni;
        }

        $tanggal = Carbon::parse($teks)->startOfDay();

        return $tanggal->gt($hariIni) ? $hariIni : $tanggal;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_detail_id' => 'required|exists:jadwal_details,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kehadiran_siswa' => 'nullable|integer|min:0|max:200',
            'tugas' => 'nullable|string',
        ], [
            'jadwal_detail_id.required' => 'Jadwal mengajar wajib dipilih.',
            'jadwal_detail_id.exists' => 'Jadwal mengajar yang dipilih tidak ditemukan.',
            'tanggal.required' => 'Tanggal mengajar wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal mengajar tidak boleh melewati hari ini.',
            'materi.required' => 'Materi pokok wajib diisi.',
            'materi.max' => 'Materi pokok maksimal 255 karakter.',
            'kehadiran_siswa.integer' => 'Jumlah kehadiran siswa harus berupa angka.',
            'kehadiran_siswa.min' => 'Jumlah kehadiran siswa tidak boleh kurang dari 0.',
        ]);

        $guruId = Auth::id();

        $jadwal = JadwalDetail::where('id', $validated['jadwal_detail_id'])
            ->where('guru_id', $guruId)
            ->first();

        if (!$jadwal) {
            return back()->with('error', 'Anda tidak memiliki akses ke jadwal tersebut.')
                ->withInput();
        }

        $existing = CatatanHarian::where('jadwal_detail_id', $validated['jadwal_detail_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->exists();

        if ($existing) {
            return back()->with('warning', 'Catatan untuk jadwal dan tanggal tersebut sudah ada. Edit catatan yang sudah tersimpan.')
                ->withInput();
        }

        CatatanHarian::create($validated);

        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan mengajar berhasil disimpan.');
    }

    public function show($id)
    {
        $guruId = Auth::id();

        $catatan = CatatanHarian::with([
                'jadwalDetail.mataPelajaranKelas.mataPelajaran',
                'jadwalDetail.mataPelajaranKelas.kelas',
            ])
            ->whereHas('jadwalDetail', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);

        return view('guru.catatan.show', [
            'title' => 'Detail Catatan',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'user' => Auth::user(),
        ]);
    }

    public function edit($id)
    {
        $guruId = Auth::id();

        $catatan = CatatanHarian::with([
                'jadwalDetail.mataPelajaranKelas.mataPelajaran',
                'jadwalDetail.mataPelajaranKelas.kelas',
            ])
            ->whereHas('jadwalDetail', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);

        return view('guru.catatan.edit', [
            'title' => 'Edit Catatan',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kehadiran_siswa' => 'nullable|integer|min:0|max:200',
            'tugas' => 'nullable|string',
        ], [
            'materi.required' => 'Materi pokok wajib diisi.',
            'materi.max' => 'Materi pokok maksimal 255 karakter.',
            'kehadiran_siswa.integer' => 'Jumlah kehadiran siswa harus berupa angka.',
            'kehadiran_siswa.min' => 'Jumlah kehadiran siswa tidak boleh kurang dari 0.',
        ]);

        $guruId = Auth::id();

        $catatan = CatatanHarian::whereHas('jadwalDetail', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);

        $catatan->update($validated);

        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan mengajar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guruId = Auth::id();

        $catatan = CatatanHarian::whereHas('jadwalDetail', function ($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);

        $catatan->delete();

        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan mengajar berhasil dihapus.');
    }
}
