<?php

namespace App\Http\Controllers;

use App\Models\TugasSiswa;
use App\Models\User;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $tugas = TugasSiswa::with('user')->get();
        return view('admin.tugas.index', [
            'tugas' => $tugas,
            'title' => 'Daftar Tugas'
        ]);
    }

    public function create()
    {
        $murid = User::where('role', 'Murid')->get();
        return view('tugas.create', [
            'murid' => $murid,
            'title' => 'Tambah Tugas Baru'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tugas' => 'required',
            'deskripsi' => 'required',
            'user_id' => 'required|exists:users,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        TugasSiswa::create($request->all());

        $user = User::find($request->user_id);
        if ($user) {
            $user->is_tugas = 1;
            $user->save();
        }

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // Menggunakan Route Model Binding
 public function show(TugasSiswa $tugas)
{
    $tugas->load('user');
    return view('admin.tugas.show', compact('tugas'))->with('title', 'Detail Tugas');
}

    // Menggunakan Route Model Binding
    public function edit(TugasSiswa $tugas)
    {
        $murid = User::where('role', 'Murid')->get();
        return view('tugas.edit', compact('tugas', 'murid'));
    }

    // Menggunakan Route Model Binding
    public function update(Request $request, TugasSiswa $tugas)
    {
        $request->validate([
            'nama_tugas' => 'required',
            'deskripsi' => 'required',
            'user_id' => 'required|exists:users,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status' => 'required|in:selesai,belum',
        ]);

        // Menggunakan update dengan data yang sudah divalidasi
        $tugas->update($request->only([
            'nama_tugas',
            'deskripsi',
            'user_id',
            'tanggal_mulai',
            'tanggal_selesai',
            'status',
        ]));

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    // Menggunakan Route Model Binding
     public function destroy($id)
    {
        $tugas = User::findOrFail($id);
        $tugas->delete();

     return redirect()->route('tugas.index')->with('success', 'tugas berhasil dihapus');
    }
}
