<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::withCount('murids')->orderBy('nama_kelas')->get();

        return view('admin.kelas.index', [
            'title' => 'Data Kelas',
            'menuAdminKelas' => 'active',
            'kelas' => $kelas,
        ]);
    }

    public function create()
    {
        return view('admin.kelas.create', [
            'title' => 'Tambah Kelas',
            'menuAdminKelas' => 'active',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas' => 'required|string|max:150',
            'tahun_ajaran' => 'required|string|max:30',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi (misal: X RPL 1).',
            'wali_kelas.required' => 'Nama wali kelas wajib diisi.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib dipilih.',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil disimpan.');
    }

    public function show($id)
    {
        $kelas = Kelas::with(['murids' => fn ($q) => $q->orderBy('nama')])->findOrFail($id);

        return view('admin.kelas.show', [
            'kelas' => $kelas,
            'title' => 'Detail Kelas ' . $kelas->nama_kelas,
            'menuAdminKelas' => 'active',
        ]);
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);

        return view('admin.kelas.edit', [
            'kelas' => $kelas,
            'title' => 'Edit Kelas',
            'menuAdminKelas' => 'active',
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas' => 'required|string|max:150',
            'tahun_ajaran' => 'required|string|max:30',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'wali_kelas.required' => 'Nama wali kelas wajib diisi.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $nama = $kelas->nama_kelas;
        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', "Kelas {$nama} berhasil dihapus.");
    }
}
