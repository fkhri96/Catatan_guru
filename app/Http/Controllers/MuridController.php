<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    /**
     * Form tambah murid
     */
    public function create($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        $title = 'Tambah Murid';

        return view('admin.murid.create', compact('kelas', 'title'));
    }

    /**
     * Simpan murid
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nama'          => 'required',
            'nis'           => 'required|unique:murid,nis',
            'jenis_kelamin' => 'required|in:L,P'
        ]);

        Murid::create([
            'kelas_id'      => $request->kelas_id,
            'nama'          => $request->nama,
            'nis'           => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()
            ->route('kelas.show', $request->kelas_id)
            ->with('success', 'Murid berhasil ditambahkan');
    }

    /**
     * Form edit murid
     */
    public function edit($id)
    {
        $murid = Murid::findOrFail($id);
        $title = 'Edit Murid';

        return view('admin.murid.edit', compact('murid', 'title'));
    }

    /**
     * Update murid
     */
    public function update(Request $request, $id)
    {
        $murid = Murid::findOrFail($id);

        $request->validate([
            'nama'          => 'required',
            'nis'           => 'required|unique:murid,nis,' . $murid->id,
            'jenis_kelamin' => 'required|in:L,P'
        ]);

        $murid->update([
            'nama'          => $request->nama,
            'nis'           => $request->nis,
            'jenis_kelamin' => $request->jenis_kelamin,
        ]);

        return redirect()
            ->route('kelas.show', $murid->kelas_id)
            ->with('success', 'Murid berhasil diperbarui');
    }

    /**
     * Hapus murid
     */
    public function destroy($id)
    {
        $murid = Murid::findOrFail($id);
        $kelasId = $murid->kelas_id;

        $murid->delete();

        return redirect()
            ->route('kelas.show', $kelasId)
            ->with('success', 'Murid berhasil dihapus');
    }
}
