<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('auth.pengaturan', [
            'title' => 'Pengaturan Akun',
            'menuAktif' => 'pengaturan',
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:8|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        $user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Password berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        $request->validateWithBag('foto', [
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_profil.required' => 'Pilih file foto profil terlebih dahulu.',
            'foto_profil.image' => 'File yang diunggah harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = Auth::user();
        $file = $request->file('foto_profil');
        $uploadDir = public_path('uploads/profil');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = strtolower($file->extension() ?: 'jpg');
        $filename = 'profil_' . $user->id . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($uploadDir, $filename);

        $this->hapusFileFotoLama($user->foto_profil);

        $user->update([
            'foto_profil' => 'uploads/profil/' . $filename,
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deleteFoto()
    {
        $user = Auth::user();

        if (empty($user->foto_profil)) {
            return redirect()->route('pengaturan.index')->with('warning', 'Belum ada foto profil untuk dihapus.');
        }

        $this->hapusFileFotoLama($user->foto_profil);

        $user->update([
            'foto_profil' => null,
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Foto profil berhasil dihapus.');
    }

    private function hapusFileFotoLama(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $normalized = str_replace('\\', '/', ltrim($relativePath, '/'));
        if (!str_starts_with($normalized, 'uploads/profil/')) {
            return;
        }

        $fullPath = public_path($normalized);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
