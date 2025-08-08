<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Murid\MuridController;
use App\Http\Controllers\Murid\TugasController as MuridTugasController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\TugasExportController;

// ================= HALAMAN AWAL =================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Rute untuk Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Umum
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pengaturan Akun
    Route::prefix('pengaturan')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });

    // Halaman Murid
    Route::prefix('siswa')->group(function () {
        Route::get('/akun', [MuridController::class, 'dataAkun'])->name('siswa.akun.index');
        Route::get('/tugas', [MuridTugasController::class, 'index'])->name('siswa.tugas.index');
    });

    // Halaman Admin
    Route::middleware('isAdmin')->group(function () {
        // User Management
        Route::prefix('user')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('user.index');
            Route::get('/create', [UserController::class, 'create'])->name('user.create');
            Route::post('/', [UserController::class, 'store'])->name('user.store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('user.update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('user.destroy');

            // Export User
            Route::get('/export/excel', [UserController::class, 'exportExcel'])->name('user.excel');
            Route::get('/export/pdf', [UserController::class, 'exportpdf'])->name('user.pdf');
        });

        // Tugas Management
        Route::prefix('tugas')->group(function () {
            Route::get('/', [TugasController::class, 'index'])->name('tugas.index');
            Route::get('/', [TugasController::class, 'index'])->name('tugas.index');
            Route::get('/create', [TugasController::class, 'create'])->name('tugas.create');
            Route::post('/', [TugasController::class, 'store'])->name('tugas.store');
            Route::get('/{id}', [TugasController::class, 'show'])->name('tugas.show');
            Route::get('/{id}/edit', [TugasController::class, 'edit'])->name('tugas.edit');
            Route::put('/{id}', [TugasController::class, 'update'])->name('tugas.update');
            Route::delete('/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');

            // Export Tugas
            Route::get('/export/excel', [TugasExportController::class, 'exportExcel'])->name('tugas.excel');
           Route::get('/export/pdf', [TugasExportController::class, 'exportPdf'])->name('tugas.pdf');
        });
    }); // Tutup middleware 'isAdmin'
}); // Tutup middleware 'auth'
