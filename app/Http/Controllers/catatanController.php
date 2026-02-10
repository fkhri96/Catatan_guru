<?php

namespace App\Http\Controllers;

use App\Models\CatatanHarian;
use App\Models\JadwalDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatatanController extends Controller
{
    // Daftar semua catatan
    public function index()
    {
        $guruId = Auth::id();
        
        $catatan = CatatanHarian::with(['jadwalDetail.mataPelajaranKelas'])
            ->whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('guru.catatan.index', [
            'title' => 'Catatan Harian',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'user' => Auth::user()
        ]);
    }
    
    // Form buat catatan baru
    public function create($jadwal_id = null)
    {
        $guruId = Auth::id();
        
    
        $jadwal = JadwalDetail::with('mataPelajaranKelas')
            ->where('guru_id', $guruId)
            ->orderBy('hari')
            ->orderBy('waktu_mulai')
            ->get();
            
        // Jika ada jadwal_id spesifik
        $selectedJadwal = null;
        if ($jadwal_id) {
            $selectedJadwal = JadwalDetail::with('mataPelajaranKelas')
                ->where('id', $jadwal_id)
                ->where('guru_id', $guruId)
                ->first();
                
            if (!$selectedJadwal) {
                return redirect()->route('guru.catatan.create')
                    ->with('error', 'Jadwal tidak ditemukan atau tidak diakses!');
            }
        }

        return view('guru.catatan.create', [
            'title' => 'Tambah Catatan',
            'menuAktif' => 'catatan',
            'jadwal' => $jadwal,
            'selectedJadwal' => $selectedJadwal,
            'user' => Auth::user()
        ]);
    }
    
    // Simpan catatan baru
    public function store(Request $request)
    {
        $request->validate([
            'jadwal_detail_id' => 'required|exists:jadwal_details,id',
            'tanggal' => 'required|date',
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kehadiran_siswa' => 'nullable|integer|min:0',
            'tugas' => 'nullable|string'
        ]);
        
        $guruId = Auth::id();
        
        // Cek apakah guru berhak membuat catatan untuk jadwal ini
        $jadwal = JadwalDetail::where('id', $request->jadwal_detail_id)
            ->where('guru_id', $guruId)
            ->first();
            
        if (!$jadwal) {
            return back()->with('error', 'Anda tidak memiliki akses untuk jadwal ini!')
                        ->withInput();
        }
        
        // Cek apakah sudah ada catatan untuk jadwal di tanggal ini
        $existing = CatatanHarian::where('jadwal_detail_id', $request->jadwal_detail_id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();
            
        if ($existing) {
            return back()->with('warning', 'Sudah ada catatan untuk jadwal ini pada tanggal tersebut!')
                        ->withInput();
        }
        
        // Simpan catatan
        CatatanHarian::create([
            'jadwal_detail_id' => $request->jadwal_detail_id,
            'tanggal' => $request->tanggal,
            'materi' => $request->materi,
            'keterangan' => $request->keterangan,
            'kehadiran_siswa' => $request->kehadiran_siswa,
            'tugas' => $request->tugas
        ]);
        
        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan berhasil disimpan!');
    }
    
    // Detail catatan
    public function show($id)
    {
        $guruId = Auth::id();
        
        $catatan = CatatanHarian::with(['jadwalDetail.mataPelajaranKelas'])
            ->whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);
            
        return view('guru.catatan.show', [
            'title' => 'Detail Catatan',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'user' => Auth::user()
        ]);
    }
    
    // Edit catatan
    public function edit($id)
    {
        $guruId = Auth::id();
        
        $catatan = CatatanHarian::with(['jadwalDetail.mataPelajaranKelas'])
            ->whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);
            
        return view('guru.catatan.edit', [
            'title' => 'Edit Catatan',
            'menuAktif' => 'catatan',
            'catatan' => $catatan,
            'user' => Auth::user()
        ]);
    }
    
    // Update catatan
    public function update(Request $request, $id)
    {
        $request->validate([
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
            'kehadiran_siswa' => 'nullable|integer|min:0',
            'tugas' => 'nullable|string'
        ]);
        
        $guruId = Auth::id();
        
        $catatan = CatatanHarian::whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);
            
        $catatan->update([
            'materi' => $request->materi,
            'keterangan' => $request->keterangan,
            'kehadiran_siswa' => $request->kehadiran_siswa,
            'tugas' => $request->tugas
        ]);
        
        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan berhasil diperbarui!');
    }
    
    // Hapus catatan
    public function destroy($id)
    {
        $guruId = Auth::id();
        
        $catatan = CatatanHarian::whereHas('jadwalDetail', function($query) use ($guruId) {
                $query->where('guru_id', $guruId);
            })
            ->findOrFail($id);
            
        $catatan->delete();
        
        return redirect()->route('guru.catatan.index')
            ->with('success', 'Catatan berhasil dihapus!');
    }
}