<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\MapelController;

// ================= HALAMAN AWAL =================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ================= LOGIN =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// ================= AUTH =================
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ================= PENGATURAN =================
    Route::prefix('pengaturan')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });

    // ================= GURU =================
    Route::middleware('auth')->prefix('guru')->group(function () {
        // Dashboard Guru
        Route::get('/dashboard', [GuruController::class, 'index'])->name('guru.dashboard');
        
        // Jadwal Guru
        Route::get('/jadwal', [GuruController::class, 'jadwal'])->name('guru.jadwal');
        
        // Catatan Harian Guru
        Route::prefix('catatan')->group(function () {
            Route::get('/', [CatatanController::class, 'index'])->name('guru.catatan.index');
            Route::get('/create', [CatatanController::class, 'create'])->name('guru.catatan.create');
            Route::post('/', [CatatanController::class, 'store'])->name('guru.catatan.store');
            Route::get('/{id}', [CatatanController::class, 'show'])->name('guru.catatan.show');
            Route::get('/{id}/edit', [CatatanController::class, 'edit'])->name('guru.catatan.edit');
            Route::put('/{id}', [CatatanController::class, 'update'])->name('guru.catatan.update');
            Route::delete('/{id}', [CatatanController::class, 'destroy'])->name('guru.catatan.destroy');
            
            // Route khusus dengan jadwal_id
            Route::get('/create/{jadwal_id}', [CatatanController::class, 'create'])->name('guru.catatan.create.withjadwal');
        });

        // Akun Guru
        Route::get('/akun', [GuruController::class, 'akun'])->name('guru.akun.index');

        // Absensi Guru
        Route::prefix('absensi')->group(function () {
            Route::get('/', [AbsensiController::class, 'pilihKelas'])->name('guru.absensi.kelas');
            Route::get('/{kelas}', [AbsensiController::class, 'form'])->name('guru.absensi.form');
            Route::post('/', [AbsensiController::class, 'store'])->name('guru.absensi.store');
        });
    });

    // ================= ADMIN =================
    Route::middleware('isAdmin')->prefix('user')->group(function () {
        // ===== USER =====
        Route::get('/', [UserController::class, 'index'])->name('user.index');
        Route::get('/create', [UserController::class, 'create'])->name('user.create');
        Route::post('/', [UserController::class, 'store'])->name('user.store');
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/{id}', [UserController::class, 'update'])->name('user.update');
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('user.destroy');
        
        // Export User
        Route::prefix('export')->group(function () {
            Route::get('/excel', [UserController::class, 'exportExcel'])->name('user.excel');
            Route::get('/pdf', [UserController::class, 'exportpdf'])->name('user.pdf');
        });

        // ===== KELAS =====
        Route::prefix('kelas')->group(function () {
            Route::get('/', [KelasController::class, 'index'])->name('kelas.index');
            Route::get('/create', [KelasController::class, 'create'])->name('kelas.create');
            Route::post('/', [KelasController::class, 'store'])->name('kelas.store');
            Route::get('/{id}', [KelasController::class, 'show'])->name('kelas.show');
            Route::get('/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
            Route::put('/{id}', [KelasController::class, 'update'])->name('kelas.update');
            Route::delete('/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');
        });

        // ===== MURID =====
        Route::prefix('murid')->group(function () {
            Route::get('/create/{kelas_id}', [MuridController::class, 'create'])->name('murid.create');
            Route::post('/', [MuridController::class, 'store'])->name('murid.store');
            Route::get('/{id}/edit', [MuridController::class, 'edit'])->name('murid.edit');
            Route::put('/{id}', [MuridController::class, 'update'])->name('murid.update');
            Route::delete('/{id}', [MuridController::class, 'destroy'])->name('murid.destroy');
        });
        
        // ===== JADWAL (Untuk Admin) =====
        Route::prefix('jadwal')->group(function () {
            Route::get('/', [JadwalController::class, 'index'])->name('admin.jadwal.index');
            Route::get('/create', [JadwalController::class, 'create'])->name('admin.jadwal.create');
            Route::post('/', [JadwalController::class, 'store'])->name('admin.jadwal.store');
            Route::get('/{id}/edit', [JadwalController::class, 'edit'])->name('admin.jadwal.edit');
            Route::put('/{id}', [JadwalController::class, 'update'])->name('admin.jadwal.update');
            Route::delete('/{id}', [JadwalController::class, 'destroy'])->name('admin.jadwal.destroy');
        });
        
        // ===== MATA PELAJARAN (Untuk Admin) =====
        Route::prefix('mapel')->group(function () {
            Route::get('/', [MapelController::class, 'index'])->name('admin.mapel.index');
            Route::get('/create', [MapelController::class, 'create'])->name('admin.mapel.create');
            Route::post('/', [MapelController::class, 'store'])->name('admin.mapel.store');
            Route::get('/{id}/edit', [MapelController::class, 'edit'])->name('admin.mapel.edit');
            Route::put('/{id}', [MapelController::class, 'update'])->name('admin.mapel.update');
            Route::delete('/{id}', [MapelController::class, 'destroy'])->name('admin.mapel.destroy');
        });
    });
    
    // ================= REDIRECT BERDASARKAN ROLE =================
    Route::get('/home', function () {
        $user = auth()->user();
        
        if ($user->role == 'Admin') {
            return redirect()->route('dashboard');
        } elseif ($user->role == 'Guru') {
            return redirect()->route('guru.dashboard');
        }
        
        return redirect()->route('dashboard');
    })->name('home');

});