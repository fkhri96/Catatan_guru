<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Murid;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    public function create($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);

        return view('admin.murid.create', [
            'kelas' => $kelas,
            'title' => 'Tambah Murid',
            'menuAdminKelas' => 'active',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:50|unique:murid,nis',
            'jenis_kelamin' => 'required|in:L,P',
        ], [
            'kelas_id.required' => 'Kelas tidak ditemukan.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak terdaftar.',
            'nama.required' => 'Nama murid wajib diisi.',
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar pada murid lain, periksa kembali nomornya.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin Laki-laki (L) atau Perempuan (P).',
        ]);

        Murid::create($validated);

        return redirect()
            ->route('kelas.show', $validated['kelas_id'])
            ->with('success', 'Murid berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $murid = Murid::with('kelas')->findOrFail($id);

        return view('admin.murid.edit', [
            'murid' => $murid,
            'title' => 'Edit Murid',
            'menuAdminKelas' => 'active',
        ]);
    }

    public function update(Request $request, $id)
    {
        $murid = Murid::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|max:50|unique:murid,nis,' . $murid->id,
            'jenis_kelamin' => 'required|in:L,P',
        ], [
            'nama.required' => 'Nama murid wajib diisi.',
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan murid lain.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Pilih jenis kelamin Laki-laki (L) atau Perempuan (P).',
        ]);

        $murid->update($validated);

        return redirect()
            ->route('kelas.show', $murid->kelas_id)
            ->with('success', 'Data murid berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $murid = Murid::findOrFail($id);
        $kelasId = $murid->kelas_id;
        $nama = $murid->nama;

        $murid->delete();

        return redirect()
            ->route('kelas.show', $kelasId)
            ->with('success', "Murid {$nama} berhasil dihapus.");
    }
}
