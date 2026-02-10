<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * Tampilkan semua kelas
     */
    public function index()
    {
        $kelas = Kelas::all();

        return view('admin.kelas.index', [
            'title' => 'Data Kelas',
            'kelas' => $kelas
        ]);
    }

    /**
     * Form tambah kelas
     */
    public function create()
    {
        return view('admin.kelas.create', [
            'title' => 'Tambah Kelas'
        ]);
    }

    /**
     * Simpan kelas baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas'   => 'required',
            'wali_kelas'   => 'required',
            'tahun_ajaran' => 'required',
        ]);

        Kelas::create([
            'nama_kelas'   => $request->nama_kelas,
            'wali_kelas'   => $request->wali_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil disimpan');
    }

    /**
     * Detail kelas
     */
    public function show($id)
{
   
    $kelas = Kelas::with('murids')->findOrFail($id);

    return view('admin.kelas.show', [
        'kelas' => $kelas,
        'title' => 'Detail Kelas',
    ]);
}
    /**
     * Form edit kelas
     */
    public function edit($id)
    {
    $kelas = Kelas::findOrFail($id);

    return view('admin.kelas.edit', [
        'kelas' => $kelas,
        'title' => 'Edit Kelas',
    ]);
    }


    /**
     * Update kelas
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas'   => 'required',
            'wali_kelas'   => 'required',
            'tahun_ajaran' => 'required',
        ]);

        $kelas = Kelas::findOrFail($id);
        $kelas->update([
            'nama_kelas'   => $request->nama_kelas,
            'wali_kelas'   => $request->wali_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui');
    }

    /**
     * Hapus kelas
     */
    public function destroy($id)
    {
        Kelas::findOrFail($id)->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus');
    }
}
