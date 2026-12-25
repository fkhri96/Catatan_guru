<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAKS_PERCOBAAN = 5;

    private const JEDA_DETIK = 60;

    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('Auth.login');
    }

    /**
     * Proses login user.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string|min:8',
        ], [
            'email.required'    => 'Email tidak boleh kosong',
            'email.email'       => 'Format email tidak valid',
            'password.required' => 'Password tidak boleh kosong',
            'password.min'      => 'Password minimal 8 karakter',
        ]);

        // Dibatasi per email dan alamat IP agar password tidak bisa ditebak berulang kali
        $kunci = 'login:' . Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            return $this->gagal($request, 'Terlalu banyak percobaan masuk.', RateLimiter::availableIn($kunci));
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();

            return redirect()->to($this->tujuanSetelahMasuk($request));
        }

        RateLimiter::hit($kunci, self::JEDA_DETIK);
        $sisa = RateLimiter::remaining($kunci, self::MAKS_PERCOBAAN);

        if ($sisa <= 0) {
            return $this->gagal($request, 'Email atau password salah.', RateLimiter::availableIn($kunci));
        }

        $pesan = 'Email atau password salah.';
        if ($sisa <= 2) {
            $pesan .= " Sisa {$sisa} percobaan sebelum harus menunggu.";
        }

        return $this->gagal($request, $pesan);
    }

    /**
     * Logout user.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda sudah keluar dari akun.');
    }

    private function gagal(Request $request, string $pesan, int $tunggu = 0): RedirectResponse
    {
        $respons = redirect()->route('login')
            ->withInput($request->only('email', 'remember'));

        if ($tunggu > 0) {
            return $respons
                ->with('error', "{$pesan} Coba lagi setelah {$tunggu} detik, atau hubungi admin sekolah.")
                ->with('tunggu', $tunggu);
        }

        return $respons->with('error', $pesan);
    }

    /**
     * Kembali ke halaman yang tadi dibuka, kecuali halaman itu milik peran lain.
     */
    private function tujuanSetelahMasuk(Request $request): string
    {
        $dashboard = route('dashboard');
        $tujuan = $request->session()->pull('url.intended', $dashboard);

        $milikGuru = Str::startsWith($tujuan, url('/guru'));
        $milikAdmin = Str::startsWith($tujuan, url('/user'));
        $peran = Auth::user()->role;

        if (($milikGuru && $peran !== 'Guru') || ($milikAdmin && $peran !== 'Admin')) {
            return $dashboard;
        }

        return $tujuan;
    }
}
