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
use App\Http\Controllers\VerifikatorSetupController;
use App\Http\Middleware\CheckVerifikatorProfile;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

<<<<<<< HEAD
// --- AUTHENTICATION (Login & Logout) ---
=======
Route::get('/aktivasi/{token}', [AuthController::class, 'showActivationForm'])->name('aktivasi.form');

>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::get('/cek-validasi/{hash}', [PinjamanController::class, 'verifikasiQr'])
    ->name('verifikasi.pinjaman')
    ->where('hash', '.*');

<<<<<<< HEAD
=======
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900

// --- 1. ROUTE ANGGOTA (MEMBER) ---
// Kita tambahkan pengecekan: Jika yang login BUKAN anggota, tendang ke dashboard aslinya.
Route::middleware(['auth', 'check.profile'])->group(function () {

    // Setup Profile Anggota
    Route::get('/setup-profile', [ProfileController::class, 'showSetupForm'])->name('profile.setup');
    Route::post('/setup-profile', [ProfileController::class, 'storeSetup'])->name('profile.store');

<<<<<<< HEAD
    // Dashboard & Fitur Anggota
    Route::get('/dashboard', function () {
        // --- LOGIKA PENJAGAAN (SATPAM) ---
        $role = Auth::user()->role;
        
        // Jika Admin nyasar ke sini -> Lempar ke Admin
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        // Jika Verifikator nyasar ke sini -> Lempar ke Verifikator
        if ($role === 'verifikator') {
            return redirect()->route('verifikator.dashboard');
        }
        
        // Jika benar Anggota -> Tampilkan Controller Anggota
        return app(DashboardController::class)->index();
    })->name('dashboard');

    // Fitur-fitur Anggota Lainnya
    Route::get('/simpanan', [SimpananController::class, 'index'])->name('simpanan.index');

    Route::get('/pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');
    Route::get('/pinjaman/create', [PinjamanController::class, 'create'])->name('pinjaman.create');
    Route::post('/pinjaman', [PinjamanController::class, 'store'])->name('pinjaman.store');

    Route::get('/settings', [ProfileController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [ProfileController::class, 'update'])->name('settings.update');
});


// --- 2. ROUTE ADMIN ---
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminController::class, 'users'])->name('users.index');          
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create'); 
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');      
    
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit'); 
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');  
    
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy'); 
});


// --- 3. ROUTE VERIFIKATOR (BENDAHARA) ---
Route::middleware(['auth', 'is_verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
    
    // A. Setup Profile (Bisa diakses walau belum lengkap datanya)
    Route::get('/setup-profile', [VerifikatorSetupController::class, 'index'])->name('setup');
    Route::post('/setup-profile', [VerifikatorSetupController::class, 'store'])->name('setup.store');

    // B. Area Kerja Bendahara (WAJIB Profile Lengkap)
    Route::middleware([CheckVerifikatorProfile::class])->group(function () {
        
        Route::get('/dashboard', [VerifikatorController::class, 'index'])->name('dashboard');
=======
    Route::middleware(['check.profile'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/simpanan', [SimpananController::class, 'index'])->name('simpanan.index');

        Route::get('/pinjaman', [PinjamanController::class, 'index'])->name('pinjaman.index');
        Route::get('/pinjaman/create', [PinjamanController::class, 'create'])->name('pinjaman.create');
        Route::post('/pinjaman', [PinjamanController::class, 'store'])->name('pinjaman.store');
        Route::get('/pinjaman/{id}/download-bukti', [PinjamanController::class, 'downloadBukti'])->name('pinjaman.download');

        Route::get('/settings', [ProfileController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [ProfileController::class, 'update'])->name('settings.update');
    });

    Route::middleware(['is_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });

    Route::middleware(['is_verifikator'])->prefix('verifikator')->name('verifikator.')->group(function () {
        Route::get('/dashboard', [VerifikatorController::class, 'index'])->name('dashboard');
        Route::get('/simpanan/create', [VerifikatorController::class, 'createSimpanan'])->name('simpanan.create');
        Route::post('/simpanan', [VerifikatorController::class, 'storeSimpanan'])->name('simpanan.store');
        Route::get('/pinjaman', [VerifikatorController::class, 'indexPinjaman'])->name('pinjaman.index');
        Route::get('/pinjaman/{id}', [VerifikatorController::class, 'showPinjaman'])->name('pinjaman.show');
        Route::post('/pinjaman/{id}/approve', [VerifikatorController::class, 'approvePinjaman'])->name('pinjaman.approve');
        Route::post('/pinjaman/{id}/reject', [VerifikatorController::class, 'rejectPinjaman'])->name('pinjaman.reject');
    });
>>>>>>> f9f0d31270e3996656ab6ff8ff9701a6f7ee9900

        // --- TAMBAHAN BARU: Route Pengaturan Profil ---
        Route::get('/settings', [VerifikatorController::class, 'settings'])->name('settings.edit');
        Route::put('/settings', [VerifikatorController::class, 'updateSettings'])->name('settings.update');
        // ----------------------------------------------

        // Input Simpanan
        Route::get('/simpanan/create', [VerifikatorController::class, 'createSimpanan'])->name('simpanan.create');
        Route::post('/simpanan', [VerifikatorController::class, 'storeSimpanan'])->name('simpanan.store');

        // Verifikasi Pinjaman
        Route::get('/verifikasi-pinjaman', [VerifikatorController::class, 'verifikasiIndex'])->name('pinjaman.verifikasi');
        
        // Aksi Approve/Reject
        Route::patch('/pinjaman/{id}/approve', [VerifikatorController::class, 'approve'])->name('pinjaman.approve');
        Route::patch('/pinjaman/{id}/reject', [VerifikatorController::class, 'reject'])->name('pinjaman.reject');
    });
});