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
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'foto_profil.required' => 'Pilih file foto profil terlebih dahulu.',
            'foto_profil.image' => 'File yang diunggah harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $user = Auth::user();
        $file = $request->file('foto_profil');
        $uploadDir = public_path('uploads/profil');

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = strtolower($file->extension() ?: 'jpg');
        $filename = 'profil_' . $user->id . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        if (!$this->simpanFotoPersegi($file->getRealPath(), $targetPath, $ext)) {
            $file->move($uploadDir, $filename);
        }

        $this->hapusFileFotoLama($user->foto_profil);

        $user->update([
            'foto_profil' => 'uploads/profil/' . $filename,
        ]);

        return redirect()->route('pengaturan.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Jaga proporsi 1:1 di server apabila browser tidak menjalankan crop canvas,
     * agar foto profil tidak pernah tersimpan gepeng atau terlalu besar.
     */
    private function simpanFotoPersegi(string $sourcePath, string $targetPath, string $ext): bool
    {
        if (!function_exists('getimagesize') || !function_exists('imagecreatetruecolor')) {
            return false;
        }

        $info = @getimagesize($sourcePath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return false;
        }

        [$w, $h, $type] = $info;
        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (!$src) {
            return false;
        }

        $side = min($w, $h);
        $cropX = (int) floor(($w - $side) / 2);
        $cropY = (int) floor(($h - $side) / 2);
        $outputSize = min(400, $side);

        $dst = imagecreatetruecolor($outputSize, $outputSize);
        if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $outputSize, $outputSize, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, $cropX, $cropY, $outputSize, $outputSize, $side, $side);
        imagedestroy($src);

        $saved = match ($ext) {
            'png' => @imagepng($dst, $targetPath, 6),
            'webp' => function_exists('imagewebp') ? @imagewebp($dst, $targetPath, 88) : @imagejpeg($dst, $targetPath, 90),
            default => @imagejpeg($dst, $targetPath, 90),
        };

        imagedestroy($dst);
        return (bool) $saved;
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
