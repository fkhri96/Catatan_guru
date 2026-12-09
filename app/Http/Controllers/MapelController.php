<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\MataPelajaranKelas;
use App\Models\User;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index()
    {
        $mapel = MataPelajaran::with(['mataPelajaranKelas.kelas', 'mataPelajaranKelas.guru'])
            ->withCount('jadwalDetails')
            ->orderBy('nama_mapel')
            ->paginate(15);

        return view('admin.mapel.index', [
            'title' => 'Kelola Mata Pelajaran',
            'menuAdminMapel' => 'active',
            'mapel' => $mapel,
        ]);
    }

    public function create()
    {
        return view('admin.mapel.create', [
            'title' => 'Tambah Mata Pelajaran',
            'menuAdminMapel' => 'active',
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
            'guruList' => User::where('role', 'Guru')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'nullable|string|max:50|unique:mata_pelajaran,kode_mapel',
            'deskripsi' => 'nullable|string|max:1000',
            'kelas_id' => 'nullable|exists:kelas,id|required_with:guru_id',
            'guru_id' => 'nullable|exists:users,id|required_with:kelas_id',
            'tahun_ajaran' => 'nullable|string|max:20',
            'semester' => 'nullable|in:Ganjil,Genap',
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah dipakai, gunakan kode lain.',
            'kelas_id.required_with' => 'Pilih kelas jika Anda memilih guru pengampu.',
            'guru_id.required_with' => 'Pilih guru pengampu jika Anda memilih kelas.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ]);

        $mapel = MataPelajaran::create([
            'nama_mapel' => $validated['nama_mapel'],
            'kode_mapel' => $validated['kode_mapel'] ?: null,
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        if (!empty($validated['kelas_id']) && !empty($validated['guru_id'])) {
            MataPelajaranKelas::firstOrCreate(
                [
                    'mata_pelajaran_id' => $mapel->id,
                    'kelas_id' => $validated['kelas_id'],
                ],
                [
                    'guru_id' => $validated['guru_id'],
                    'tahun_ajaran' => $validated['tahun_ajaran'] ?? (date('Y') . '/' . (date('Y') + 1)),
                    'semester' => $validated['semester'] ?? 'Ganjil',
                ]
            );
        }

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $mapel = MataPelajaran::with(['mataPelajaranKelas.kelas', 'mataPelajaranKelas.guru'])
            ->withCount('jadwalDetails')
            ->findOrFail($id);

        return view('admin.mapel.edit', [
            'title' => 'Edit Mata Pelajaran',
            'menuAdminMapel' => 'active',
            'mapel' => $mapel,
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
            'guruList' => User::where('role', 'Guru')->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'kode_mapel' => 'nullable|string|max:50|unique:mata_pelajaran,kode_mapel,' . $mapel->id,
            'deskripsi' => 'nullable|string|max:1000',
            'kelas_id' => 'nullable|exists:kelas,id|required_with:guru_id',
            'guru_id' => 'nullable|exists:users,id|required_with:kelas_id',
            'tahun_ajaran' => 'nullable|string|max:20',
            'semester' => 'nullable|in:Ganjil,Genap',
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'kode_mapel.unique' => 'Kode mata pelajaran sudah dipakai mata pelajaran lain.',
            'kelas_id.required_with' => 'Pilih kelas jika Anda ingin menambahkan penugasan guru.',
            'guru_id.required_with' => 'Pilih guru pengampu jika Anda memilih kelas.',
            'semester.in' => 'Semester harus Ganjil atau Genap.',
        ]);

        $mapel->update([
            'nama_mapel' => $validated['nama_mapel'],
            'kode_mapel' => $validated['kode_mapel'] ?: null,
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        if (!empty($validated['kelas_id']) && !empty($validated['guru_id'])) {
            MataPelajaranKelas::updateOrCreate(
                [
                    'mata_pelajaran_id' => $mapel->id,
                    'kelas_id' => $validated['kelas_id'],
                ],
                [
                    'guru_id' => $validated['guru_id'],
                    'tahun_ajaran' => $validated['tahun_ajaran'] ?? (date('Y') . '/' . (date('Y') + 1)),
                    'semester' => $validated['semester'] ?? 'Ganjil',
                ]
            );
        }

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$mapel->nama_mapel} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::withCount('jadwalDetails')->findOrFail($id);

        if ($mapel->jadwal_details_count > 0) {
            return redirect()->route('admin.mapel.index')
                ->with('error', "Mata pelajaran {$mapel->nama_mapel} masih dipakai di {$mapel->jadwal_details_count} jadwal. Hapus jadwal terkait terlebih dahulu.");
        }

        $nama = $mapel->nama_mapel;
        $mapel->delete();

        return redirect()->route('admin.mapel.index')
            ->with('success', "Mata pelajaran {$nama} berhasil dihapus.");
    }
}
