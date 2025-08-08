<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    // Menampilkan form edit password
    public function index()
    {
        return view('auth.pengaturan', [
            'title' => 'Edit Password',
            'menuAktif' => 'pengaturan'
        ]);
    }

    // Proses update password
    public function update(Request $request)
    {
        $validasi = $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi',
            'password_baru.required' => 'Password baru wajib diisi',
            'password_baru.min' => 'Password harus minimal 8 karakter',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok'
        ]);

        $user = Auth::user();

        // Verifikasi password lama
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai');
        }

        // Update password baru
        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        // Ganti rute redirect ke 'dashboard'
        return redirect()->route('dashboard')->with('success', 'Password berhasil diperbarui!');
    }
}
