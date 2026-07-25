<?php
// routes/web.php — VERSI FINAL
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NilaiController;
 
// ============================================================
// ROUTE TAMU (Guest)
// Hanya bisa diakses jika BELUM login.
// Jika user yang sudah login mencoba akses /login,
// Laravel otomatis redirect ke dashboard.
// ============================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
 
// ============================================================
// ROUTE TERAUTENTIKASI
// Hanya bisa diakses jika SUDAH login.
// ============================================================
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
 
    // Resource Routes
    Route::resource('prodi', ProdiController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('nilai', NilaiController::class);
 
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
