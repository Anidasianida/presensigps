<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\ProfileController;

// ---------------------------------------------------------------------
// RUTE GUEST (Tidak memerlukan login: Login, Proses Login)
// ---------------------------------------------------------------------
Route::middleware(['guest:karyawan'])->group(function () {
    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::post('/proseslogin', [AuthController::class, 'proseslogin'])->name('proseslogin');
});


// ---------------------------------------------------------------------
// RUTE KHUSUS KARYAWAN (Dashboard, Presensi, Profil, Histori, Izin)
// ---------------------------------------------------------------------
Route::middleware(['auth:karyawan'])->group(function () {

    // --- Dashboard & Logout ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/proseslogout', [AuthController::class, 'proseslogout'])->name('proseslogout');

    // --- Presensi ---
    Route::prefix('presensi')->name('presensi.')->group(function () {
        // Presensi Harian
        Route::get('/create', [PresensiController::class, 'create'])->name('create');
        Route::post('/store', [PresensiController::class, 'store'])->name('store');
        
        // Histori Presensi
        Route::get('/histori', [PresensiController::class, 'histori'])->name('histori'); 
        
        // --- FITUR IZIN (Izin, Sakit, Cuti) ---
        // 1. Halaman Daftar/Histori Izin
        Route::get('/izin', [PresensiController::class, 'izin'])->name('izin'); 
        
        // 2. Form Pembuatan Izin
        // URL: /presensi/izin/buat, Name: presensi.buatizin
        Route::get('/izin/buat', [PresensiController::class, 'buatizin'])->name('buatizin');
        
        // 3. Proses Penyimpanan Izin (POST)
        // URL: /presensi/izin/store, Name: presensi.storeizin
        Route::post('/izin/store', [PresensiController::class, 'storeizin'])->name('storeizin');
    });

    // --- Profile (edit & update) ---
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


// ---------------------------------------------------------------------
// RUTE KHUSUS ADMIN (Jika admin punya guard 'web')
// ---------------------------------------------------------------------
Route::middleware(['auth:web'])->group(function () {

    // --- Dashboard Admin ---
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // --- Profile (edit & update) ---
    Route::get('/admin/profile/edit', [ProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::post('/admin/profile/update', [ProfileController::class, 'update'])->name('admin.profile.update');

    // --- Logout Admin ---
    Route::get('/admin/logout', [AuthController::class, 'proseslogout'])->name('admin.logout');
});
