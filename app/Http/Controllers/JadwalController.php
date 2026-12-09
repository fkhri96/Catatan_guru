<?php

namespace App\Http\Controllers;

use App\Models\JadwalDetail;
use App\Models\Kelas;
use App\Models\MataPelajaranKelas;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        $query = JadwalDetail::with([
            'mataPelajaranKelas.mataPelajaran',
            'mataPelajaranKelas.kelas',
            'mataPelajaranKelas.guru',
            'guru',
        ]);

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('guru_id')) {
            $query->where('guru_id', $request->guru_id);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('mataPelajaranKelas', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        if ($request->filled('mapel_id')) {
            $query->whereHas('mataPelajaranKelas', function ($q) use ($request) {
                $q->where('mata_pelajaran_id', $request->mapel_id);
            });
        }

        $jadwal = $query
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('waktu_mulai')
            ->paginate(15)
            ->withQueryString();

        $hasFilter = $request->filled('hari')
            || $request->filled('guru_id')
            || $request->filled('kelas_id')
            || $request->filled('mapel_id');

        return view('admin.jadwal.index', [
            'title' => 'Kelola Jadwal Mengajar',
            'menuAdminJadwal' => 'active',
            'guruList' => $guruList,
            'kelasList' => $kelasList,
            'jadwal' => $jadwal,
            'hasFilter' => $hasFilter,
        ]);
    }

    public function create()
    {
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mataPelajaranKelasList = MataPelajaranKelas::with(['mataPelajaran', 'kelas', 'guru'])
            ->orderBy('mata_pelajaran_id')
            ->get();

        return view('admin.jadwal.create', [
            'title' => 'Tambah Jadwal Mengajar',
            'menuAdminJadwal' => 'active',
            'guruList' => $guruList,
            'kelasList' => $kelasList,
            'mataPelajaranKelasList' => $mataPelajaranKelasList,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateJadwal($request);
        JadwalDetail::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal mengajar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal = JadwalDetail::with(['mataPelajaranKelas.mataPelajaran', 'mataPelajaranKelas.kelas', 'guru'])
            ->findOrFail($id);
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $mataPelajaranKelasList = MataPelajaranKelas::with(['mataPelajaran', 'kelas', 'guru'])
            ->orderBy('mata_pelajaran_id')
            ->get();

        return view('admin.jadwal.edit', [
            'title' => 'Edit Jadwal Mengajar',
            'menuAdminJadwal' => 'active',
            'jadwal' => $jadwal,
            'guruList' => $guruList,
            'mataPelajaranKelasList' => $mataPelajaranKelasList,
        ]);
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalDetail::findOrFail($id);
        $validated = $this->validateJadwal($request);

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal mengajar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalDetail::with('mataPelajaranKelas.mataPelajaran')->findOrFail($id);
        $mapelNama = $jadwal->mataPelajaranKelas->mataPelajaran->nama_mapel ?? 'Jadwal';
        $hari = $jadwal->hari;
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', "Jadwal {$mapelNama} ({$hari}) berhasil dihapus.");
    }

    private function validateJadwal(Request $request): array
    {
        // Potong detik bila browser mengirim format H:i:s
        $request->merge([
            'waktu_mulai' => $request->waktu_mulai ? substr($request->waktu_mulai, 0, 5) : null,
            'waktu_selesai' => $request->waktu_selesai ? substr($request->waktu_selesai, 0, 5) : null,
        ]);

        return $request->validate([
            'guru_id' => 'required|exists:users,id',
            'mata_pelajaran_kelas_id' => 'required|exists:mata_pelajaran_kelas,id',
            'hari' => 'required|string|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'jam_ke_mulai' => 'nullable|integer|min:1|max:12',
            'jam_ke_selesai' => 'nullable|integer|min:1|max:12|gte:jam_ke_mulai',
            'is_aktif' => 'required|boolean',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'guru_id.required' => 'Guru pengajar wajib dipilih.',
            'guru_id.exists' => 'Guru yang dipilih tidak ditemukan.',
            'mata_pelajaran_kelas_id.required' => 'Mata pelajaran dan kelas wajib dipilih.',
            'mata_pelajaran_kelas_id.exists' => 'Penugasan mata pelajaran dan kelas tidak valid.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Pilih hari antara Senin sampai Sabtu.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'waktu_mulai.date_format' => 'Format waktu mulai harus JJ:MM.',
            'waktu_selesai.required' => 'Waktu selesai wajib diisi.',
            'waktu_selesai.date_format' => 'Format waktu selesai harus JJ:MM.',
            'waktu_selesai.after' => 'Waktu selesai harus lebih lambat dari waktu mulai.',
            'jam_ke_mulai.integer' => 'Jam ke mulai harus berupa angka.',
            'jam_ke_selesai.gte' => 'Jam ke selesai tidak boleh lebih kecil dari jam ke mulai.',
        ]);
    }
}
