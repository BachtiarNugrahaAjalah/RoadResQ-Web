<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\Masyarakat\ReportController as MasyarakatReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicReportController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. HALAMAN PUBLIK (TANPA LOGIN)
// =========================================================================
Route::get('/', [PublicReportController::class, 'home'])->name('home');
Route::get('/laporan-publik', [PublicReportController::class, 'index'])->name('public.reports.index');
Route::get('/laporan-publik/{report:report_code}', [PublicReportController::class, 'show'])->name('public.reports.show');

// =========================================================================
// 2. LOOKUP JSON (Cascading Wilayah Lampung, Kategori, Nominatim Proxy)
// =========================================================================
Route::prefix('lookup')->name('lookup.')->group(function () {
    Route::get('/regencies/{regency}/districts', [LookupController::class, 'districts'])->name('districts');
    Route::get('/infrastructure-categories/{category}/damages', [LookupController::class, 'damages'])->name('damages');
    Route::get('/reverse-geocode', [LookupController::class, 'reverseGeocode'])
        ->middleware('throttle:30,1')
        ->name('reverse-geocode');
});

// =========================================================================
// 3. AUTENTIKASI & RESET KATA SANDI
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-kata-sandi/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-kata-sandi', [AuthController::class, 'resetPassword'])->name('password.update');
});

// =========================================================================
// 4. AREA TERAUTENTIKASI UMUM (Logout, Profil, Notifikasi)
// =========================================================================
Route::middleware(['auth', 'role'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profil', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/kata-sandi', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{notification}/buka', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

// =========================================================================
// 5. AREA MASYARAKAT
// =========================================================================
Route::middleware(['auth', 'role:masyarakat'])->prefix('masyarakat')->name('masyarakat.')->group(function () {
    Route::get('/dashboard', [MasyarakatReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [MasyarakatReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/buat', [MasyarakatReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [MasyarakatReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}', [MasyarakatReportController::class, 'show'])->name('reports.show');
    Route::post('/laporan/{report}/batalkan', [MasyarakatReportController::class, 'cancel'])->name('reports.cancel');
});
