<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class MasukTest extends TestCase
{
    use RefreshDatabase;

    private function akun(string $role = 'Guru'): User
    {
        return User::create([
            'nama' => 'Akun Uji',
            'email' => strtolower($role) . '@uji.test',
            'role' => $role,
            'password' => 'sandi-uji-123',
        ]);
    }

    private function masuk(string $email, string $password, array $lain = [])
    {
        return $this->from('/login')->post('/login', ['email' => $email, 'password' => $password] + $lain);
    }

    public function test_halaman_login_tampil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke akun Anda')->assertSee('Lupa password');
    }

    public function test_guru_masuk_dan_dibawa_ke_dashboard(): void
    {
        $akun = $this->akun();

        $this->masuk($akun->email, 'sandi-uji-123')->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($akun);
        $this->get('/login')->assertRedirect(route('dashboard'));
    }

    public function test_password_salah_mempertahankan_email(): void
    {
        $akun = $this->akun();

        $this->masuk($akun->email, 'sandi-salah-999')
            ->assertRedirect('/login')
            ->assertSessionHas('error', 'Email atau password salah.')
            ->assertSessionHasInput('email', $akun->email)
            ->assertSessionMissing('_old_input.password');
        $this->assertGuest();
    }

    public function test_percobaan_dibatasi_setelah_lima_kali_gagal(): void
    {
        $akun = $this->akun();

        for ($i = 1; $i <= 5; $i++) {
            $this->masuk($akun->email, 'sandi-salah-999');
        }

        $this->masuk($akun->email, 'sandi-uji-123')->assertSessionHas('tunggu');
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->masuk($akun->email, 'sandi-uji-123');
        $this->assertAuthenticated();
    }

    public function test_ingat_saya_hanya_saat_dicentang(): void
    {
        $akun = $this->akun();
        $kuki = Auth::guard()->getRecallerName();

        $this->masuk($akun->email, 'sandi-uji-123')->assertCookieMissing($kuki);
        $this->post('/logout');
        $this->masuk($akun->email, 'sandi-uji-123', ['remember' => '1'])->assertCookie($kuki);
    }

    public function test_kembali_ke_halaman_yang_tadi_dibuka(): void
    {
        $akun = $this->akun();

        $this->get('/guru/absensi')->assertRedirect('/login');
        $this->masuk($akun->email, 'sandi-uji-123')->assertRedirect(url('/guru/absensi'));
    }

    public function test_admin_tidak_dibawa_ke_halaman_guru(): void
    {
        $admin = $this->akun('Admin');

        $this->get('/guru/absensi')->assertRedirect('/login');
        $this->masuk($admin->email, 'sandi-uji-123')->assertRedirect(route('dashboard'));
    }
}
