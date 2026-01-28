<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VerifikatorController;
use App\Http\Controllers\PembayaranController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================
// 1. PUBLIC ROUTES
// ==========================
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/aktivasi/{token}', [AuthController::class, 'showActivationForm'])->name('aktivasi.form');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Verifikasi QR (Publik)
Route::get('/cek-validasi/{hash}', [PinjamanController::class, 'verifikasiQr'])
    ->name('verifikasi.pinjaman')
    ->where('hash', '.*');


// ==========================
// 2. AUTHENTICATED ROUTES
// ==========================
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // ----------------------------------------------------
    // A. ROUTE ANGGOTA (MEMBER)
    // ----------------------------------------------------
    
    // GRUP 1: HANYA CEK "APAKAH ANGGOTA?" (Tanpa Cek Profil)
    Route::middleware(['is_anggota'])->group(function () {
        Route::get('/setup-profile', [ProfileController::class, 'showSetupForm'])->name('profile.setup');
        Route::post('/setup-profile', [ProfileController::class, 'storeSetup'])->name('profile.store');
    });

    // GRUP 2: CEK ANGGOTA + CEK PROFIL LENGKAP
    Route::middleware(['is_anggota', 'check.profile'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Simpanan
        Route::get('/simpanan', [SimpananController::class, 'index'])->name('simpanan.index');

        // Pinjaman
        Route::get('/pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');
        Route::get('/pinjaman/create', [PinjamanController::class, 'create'])->name('pinjaman.create');
        Route::post('/pinjaman', [PinjamanController::class, 'store'])->name('pinjaman.store');
        
        Route::get('/pinjaman/{id}/download-bukti', [PinjamanController::class, 'downloadBukti'])->name('pinjaman.download');
        Route::get('/pinjaman/{id}', [PinjamanController::class, 'show'])->name('pinjaman.show');

        // Pengaturan Profil
        Route::get('/settings', [ProfileController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [ProfileController::class, 'update'])->name('settings.update');

        // Bayar Angsuran
        Route::get('/pinjaman/{id}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
        Route::post('/pinjaman/{id}/bayar', [PembayaranController::class, 'store'])->name('pembayaran.store');
        Route::get('/pinjaman/{id}/riwayat', [PinjamanController::class, 'riwayatAngsuran'])->name('pinjaman.riwayat');
    });


    // ----------------------------------------------------
    // B. ROUTE ADMIN (Bebas dari 'check.profile')
    // ----------------------------------------------------
    Route::middleware(['is_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        
        // Manajemen Users
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });


    // ----------------------------------------------------
    // C. ROUTE VERIFIKATOR (Bebas dari 'check.profile')
    // ----------------------------------------------------
    Route::middleware(['is_verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
        
        Route::get('/dashboard', [VerifikatorController::class, 'index'])->name('dashboard');

        Route::get('/settings', [VerifikatorController::class, 'settings'])->name('settings.edit');
        Route::put('/settings', [VerifikatorController::class, 'updateSettings'])->name('settings.update');

        // === SIMPANAN ===
        Route::get('/simpanan/create', [VerifikatorController::class, 'createSimpanan'])->name('simpanan.create');
        Route::post('/simpanan', [VerifikatorController::class, 'storeSimpanan'])->name('simpanan.store');
        
        // [AJAX] Route AJAX History SIMPANAN (Untuk Tabel Dinamis)
        // Pastikan Controller VerifikatorController atau SimpananController memiliki method ini
        // Sesuai kode sebelumnya, kita arahkan ke SimpananController:
        Route::get('/simpanan/history/{id}', [SimpananController::class, 'getHistoryAnggota'])->name('simpanan.history');


        // === PINJAMAN & PERSETUJUAN ===
        Route::get('/pinjaman', [VerifikatorController::class, 'indexPinjaman'])->name('pinjaman.index'); 
        Route::get('/pinjaman/verifikasi', [VerifikatorController::class, 'verifikasiIndex'])->name('pinjaman.verifikasi'); 
        
        Route::get('/pinjaman/{id}', [VerifikatorController::class, 'showPinjaman'])->name('pinjaman.show'); 
        
        // [ACTION] Approve & Reject Pinjaman (Tempat Generate Tagihan Otomatis)
        // Pastikan VerifikatorController punya method approvePinjaman & rejectPinjaman
        Route::post('/pinjaman/{id}/approve', [VerifikatorController::class, 'approvePinjaman'])->name('pinjaman.approve');
        Route::post('/pinjaman/{id}/reject', [VerifikatorController::class, 'rejectPinjaman'])->name('pinjaman.reject');


        // === PEMBAYARAN ===
        Route::get('/verifikasi-pembayaran', [VerifikatorController::class, 'indexPembayaran'])->name('pembayaran.verifikasi');
        Route::post('/pembayaran/{id}/approve', [VerifikatorController::class, 'approvePembayaran'])->name('pembayaran.approve');
        Route::post('/pembayaran/{id}/reject', [VerifikatorController::class, 'rejectPembayaran'])->name('pembayaran.reject');
        
    });

}); // <--- BATAS AKHIR MIDDLEWARE AUTH


// ====================================================
// 3. ROUTE UTILITY (Session Check & Isolation)
// ====================================================
// PENTING: Route ini ditaruh DILUAR middleware auth & guest
// agar bisa diakses dalam kondisi apapun (Netral).

// 1. Halaman Isolasi (Pemberitahuan Akun Berubah)
Route::get('/account-changed', function () {
    // Pastikan file ini ada: resources/views/account_changed.blade.php
    return view('account_changed'); 
})->name('account.changed');

// 2. API Cek Sesi untuk Javascript
Route::get('/check-session-user', function () {
    return response()->json([
        'user_id' => Auth::id() // Return ID user atau null
    ]);
});