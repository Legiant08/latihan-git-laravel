<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\TugasTokoController;
use App\Http\Controllers\TugasLaporanController;

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::prefix('matakuliah')->group(function () {
    // Jika user buka /matakuliah, jalankan fungsi 'index' di MataKuliahController
    Route::get('/', [MataKuliahController::class, 'index']);

    // Jika user buka /matakuliah/KODE (contoh: /matakuliah/IF201), jalankan fungsi 'detail'
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::prefix('tugas-toko')->group(function () {
    Route::get('/', [TugasTokoController::class, 'index']);
    Route::get('/hitung/{kode}', [TugasTokoController::class, 'hitungHarga']);
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::prefix('tugas/laporan')->group(function () {
    Route::get('/', [TugasLaporanController::class, 'index']);
    Route::get('/pdf', [TugasLaporanController::class, 'exportPdf']);
    Route::get('/excel', [TugasLaporanController::class, 'exportExcel']);
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Buku</h1><p>Halo Pustakawan, Anda memiliki hak akses penuh mengelola inventaris buku.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Silakan pilih buku yang ingin Anda pinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});