<?php

use App\Http\Controllers\Admin\ArchiveController as AdminArchiveController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RegionController as AdminRegionController;
use App\Http\Controllers\Admin\SystemController as AdminSystemController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dinas\ReportController as DinasReportController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\Masyarakat\ReportController as MasyarakatReportController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Pengawas\ReportController as PengawasReportController;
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

// =========================================================================
// 6. AREA PEGAWAI DINAS (Urgensi Eksklusif, Penugasan per Kecamatan, Ekspor Global)
// =========================================================================
Route::middleware(['auth', 'role:pegawai_dinas'])->prefix('dinas')->name('dinas.')->group(function () {
    Route::get('/dashboard', [DinasReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [DinasReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/{report}', [DinasReportController::class, 'show'])->name('reports.show');
    Route::post('/laporan/{report}/tugaskan', [DinasReportController::class, 'assign'])->name('reports.assign');
    Route::post('/laporan/{report}/urgensi', [DinasReportController::class, 'updateUrgency'])->name('reports.urgency');
    Route::post('/laporan/{report}/alihkan', [DinasReportController::class, 'reassign'])->name('reports.reassign');

    Route::get('/ekspor', [DinasReportController::class, 'exportsIndex'])->name('exports.index');
    Route::get('/ekspor/pdf', [DinasReportController::class, 'exportPdf'])->name('exports.pdf');
    Route::get('/ekspor/xlsx', [DinasReportController::class, 'exportXlsx'])->name('exports.xlsx');
});

// =========================================================================
// 7. AREA PENGAWAS LAPANGAN (Hanya Laporan Ditugaskan, Tanpa Ubah Urgensi)
// =========================================================================
Route::middleware(['auth', 'role:pengawas_lapangan'])->prefix('pengawas')->name('pengawas.')->group(function () {
    Route::get('/dashboard', [PengawasReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/tugas', [PengawasReportController::class, 'index'])->name('reports.index');
    Route::get('/tugas/{report}', [PengawasReportController::class, 'show'])->name('reports.show');
    Route::post('/tugas/{report}/verifikasi', [PengawasReportController::class, 'verify'])->name('reports.verify');
    Route::post('/tugas/{report}/tolak', [PengawasReportController::class, 'reject'])->name('reports.reject');
    Route::post('/tugas/{report}/mulai', [PengawasReportController::class, 'startHandling'])->name('reports.start');
    Route::post('/tugas/{report}/progres', [PengawasReportController::class, 'progress'])->name('reports.progress');
    Route::post('/tugas/{report}/selesai', [PengawasReportController::class, 'complete'])->name('reports.complete');

    Route::get('/ekspor', [PengawasReportController::class, 'exportsIndex'])->name('exports.index');
    Route::get('/ekspor/pdf', [PengawasReportController::class, 'exportPdf'])->name('exports.pdf');
    Route::get('/ekspor/xlsx', [PengawasReportController::class, 'exportXlsx'])->name('exports.xlsx');
});

// =========================================================================
// 8. AREA SUPER ADMIN (Agregat, Pengguna, Wilayah Lampung, Kategori, Arsip Final)
// =========================================================================
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');

    Route::get('/wilayah', [AdminRegionController::class, 'index'])->name('regions.index');
    Route::post('/wilayah/kabupaten', [AdminRegionController::class, 'storeRegency'])->name('regions.regencies.store');
    Route::post('/wilayah/kabupaten/{regency}/toggle', [AdminRegionController::class, 'toggleRegency'])->name('regions.regencies.toggle');
    Route::post('/wilayah/kecamatan', [AdminRegionController::class, 'storeDistrict'])->name('regions.districts.store');
    Route::post('/wilayah/kecamatan/{district}/toggle', [AdminRegionController::class, 'toggleDistrict'])->name('regions.districts.toggle');

    Route::get('/kategori', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori/infrastruktur', [AdminCategoryController::class, 'storeInfrastructure'])->name('categories.infra.store');
    Route::post('/kategori/infrastruktur/{category}/toggle', [AdminCategoryController::class, 'toggleInfrastructure'])->name('categories.infra.toggle');
    Route::post('/kategori/kerusakan', [AdminCategoryController::class, 'storeDamage'])->name('categories.damage.store');
    Route::post('/kategori/kerusakan/{damage}/toggle', [AdminCategoryController::class, 'toggleDamage'])->name('categories.damage.toggle');

    Route::get('/arsip', [AdminArchiveController::class, 'index'])->name('archives.index');
    Route::post('/arsip/{report}/arsipkan', [AdminArchiveController::class, 'archive'])->name('archives.archive');
    Route::post('/arsip/{report}/pulihkan', [AdminArchiveController::class, 'restore'])->name('archives.restore');

    Route::get('/log-email', [AdminSystemController::class, 'emailLogs'])->name('email-logs.index');
    Route::post('/log-email/{log}/retry', [AdminSystemController::class, 'retryEmail'])->name('email-logs.retry');

    Route::get('/konfigurasi', [AdminSystemController::class, 'settings'])->name('settings.index');
    Route::put('/konfigurasi', [AdminSystemController::class, 'updateSettings'])->name('settings.update');
});
