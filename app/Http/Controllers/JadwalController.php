<?php

namespace App\Http\Controllers;

use App\Models\JadwalDetail;
use App\Models\User;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\MataPelajaranKelas;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        // PERBAIKAN: Relasi yang benar
        $jadwal = JadwalDetail::with(['mataPelajaranKelas.mataPelajaran', 'guru'])
            ->orderBy('hari')
            ->orderBy('waktu_mulai') // GANTI: jam_mulai -> waktu_mulai
            ->get();

        return view('admin.jadwal.index', [
            'title'     => 'Kelola Jadwal Mengajar',
            'guruList'  => $guruList,
            'kelasList' => $kelasList,
            'jadwal'    => $jadwal,
        ]);
    }

    public function create()
    {
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        // PERBAIKAN: Ambil data mata_pelajaran_kelas, bukan mata_pelajaran
        $mataPelajaranKelasList = MataPelajaranKelas::with(['mataPelajaran', 'kelas', 'guru'])
            ->orderBy('mata_pelajaran_id')
            ->get();

        return view('admin.jadwal.create', [
            'title'     => 'Tambah Jadwal Mengajar',
            'guruList'  => $guruList,
            'kelasList' => $kelasList,
            'mataPelajaranKelasList' => $mataPelajaranKelasList, // GANTI NAMA VARIABLE
        ]);
    }

    public function store(Request $request)
    {
        // VALIDASI - PERBAIKAN: sesuai dengan struktur tabel
        $validated = $request->validate([
            'guru_id' => 'required|exists:users,id',
            'mata_pelajaran_kelas_id' => 'required|exists:mata_pelajaran_kelas,id', // GANTI: mapel_id
            'hari' => 'required|string|max:10|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'waktu_mulai' => 'required|date_format:H:i', // GANTI: jam_mulai
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai', // GANTI: jam_selesai
            'jam_ke_mulai' => 'nullable|integer|min:1|max:12',
            'jam_ke_selesai' => 'nullable|integer|min:1|max:12|gte:jam_ke_mulai',
            'is_aktif' => 'boolean',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // SIMPAN DATA
        JadwalDetail::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $guruList = User::where('role', 'Guru')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        
        // PERBAIKAN: Ambil mata_pelajaran_kelas
        $mataPelajaranKelasList = MataPelajaranKelas::with(['mataPelajaran', 'kelas', 'guru'])
            ->orderBy('mata_pelajaran_id')
            ->get();

        $jadwal = JadwalDetail::findOrFail($id);

        return view('admin.jadwal.edit', [
            'title'     => 'Edit Jadwal Mengajar',
            'jadwal'    => $jadwal,
            'guruList'  => $guruList,
            'kelasList' => $kelasList,
            'mataPelajaranKelasList' => $mataPelajaranKelasList,
        ]);
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalDetail::findOrFail($id);
        
        // VALIDASI - PERBAIKAN: sama dengan store
        $validated = $request->validate([
            'guru_id' => 'required|exists:users,id',
            'mata_pelajaran_kelas_id' => 'required|exists:mata_pelajaran_kelas,id',
            'hari' => 'required|string|max:10|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'jam_ke_mulai' => 'nullable|integer|min:1|max:12',
            'jam_ke_selesai' => 'nullable|integer|min:1|max:12|gte:jam_ke_mulai',
            'is_aktif' => 'boolean',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // UPDATE DATA
        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jadwal = JadwalDetail::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus!');
    }
}