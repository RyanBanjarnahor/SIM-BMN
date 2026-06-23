<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NeracaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgendaController; 
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\AkumulasiController;
use App\Http\Middleware\IsSuperadmin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. HALAMAN UTAMA (Langsung diarahkan ke Login)
// =========================================================================
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});


// =========================================================================
// 2. FITUR AUTH (Login/Register/Logout)
// =========================================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================================================================
// 🔒 AREA TERKUNCI: WAJIB LOGIN (Middleware 'auth')
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // 3. FITUR UTAMA DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rute untuk Log Aktivitas Real-Time
    Route::get('/live-logs', [DashboardController::class, 'getLiveLogs'])->name('logs.live');
    
    // =========================================================================
    // FITUR PROFILE SATUAN KERJA (LENGKAP DENGAN CRUD)
    // =========================================================================
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    Route::post('/profile/satker', [ProfileController::class, 'storeSatker'])->name('satker.store');
    Route::get('/profile/satker/{id}/edit', [ProfileController::class, 'editSatker'])->name('satker.edit');
    Route::put('/profile/satker/{id}', [ProfileController::class, 'updateSatker'])->name('satker.update');
    Route::delete('/profile/satker/{id}', [ProfileController::class, 'destroySatker'])->name('satker.destroy');

    // 4. LAYANAN & ASET LAINNYA
    Route::get('/layanan', [DokumentasiController::class, 'index'])->name('layanan.index');
    Route::post('/assets/store', [DashboardController::class, 'store'])->name('assets.store');

    // 5. KELOMPOK FITUR TEMUAN BMN
    Route::get('/temuan/cetak', [DashboardController::class, 'cetakTemuan'])->name('temuan.cetak'); 
    Route::get('/temuan', [DashboardController::class, 'temuan'])->name('temuan.index');
    Route::post('/temuan', [DashboardController::class, 'temuanStore'])->name('temuan.store');
    Route::put('/temuan/{id}', [DashboardController::class, 'temuanUpdate'])->name('temuan.update');
    Route::delete('/temuan/{id}', [DashboardController::class, 'temuanDestroy'])->name('temuan.destroy');

    // =========================================================================
    // 6. KELOMPOK FITUR NERACA
    // =========================================================================
    Route::get('/neraca-bmn', [NeracaController::class, 'index'])->name('neraca.index');
    
    // 👇 SUDAH DIPERBARUI MENJADI POST UNTUK MENERIMA GAMBAR GRAFIK 👇
    Route::post('/neraca-bmn/cetak', [NeracaController::class, 'cetak'])->name('neraca.cetak');
    
    Route::get('/profile/neraca-data/{kode_unit}', [NeracaController::class, 'getData'])->name('neraca.get_data');
    
    // SUDAH DIPERBARUI KE storeProfile 
    Route::post('/profile/neraca-store', [NeracaController::class, 'storeProfile'])->name('neraca.store_profile');

    // ROUTE UNTUK FITUR CRUD NERACA BMN 
    Route::post('/neraca', [NeracaController::class, 'store'])->name('neraca.store');
    Route::put('/neraca/{id}', [NeracaController::class, 'update'])->name('neraca.update');
    Route::delete('/neraca/{id}', [NeracaController::class, 'destroy'])->name('neraca.destroy');

    // ✅ EXPORT EXCEL NERACA BMN
    Route::get('/neraca/export-excel', [NeracaController::class, 'exportExcel'])->name('neraca.export.excel');

    // =========================================================================

    // 7. KELOMPOK FITUR PELAPORAN BMN
    Route::get('/pelaporan/cetak', [DashboardController::class, 'cetakPelaporan'])->name('pelaporan.cetak'); 
    Route::get('/pelaporan', [DashboardController::class, 'pelaporan'])->name('pelaporan.index');
    Route::post('/pelaporan', [DashboardController::class, 'pelaporanStore'])->name('pelaporan.store');
    Route::put('/pelaporan/{id}', [DashboardController::class, 'pelaporanUpdate'])->name('pelaporan.update');
    Route::delete('/pelaporan/{id}', [DashboardController::class, 'pelaporanDestroy'])->name('pelaporan.destroy');

    // 8. KELOMPOK FITUR STATISTIK
    Route::post('/statistik', [DashboardController::class, 'storeStatistik'])->name('statistik.store');
    Route::put('/statistik/{id}', [DashboardController::class, 'updateStatistik'])->name('statistik.update');
    Route::delete('/statistik/{id}', [DashboardController::class, 'destroyStatistik'])->name('statistik.destroy');

    // =========================================================================
    // FITUR AGENDA DAN JADWAL (CRUD)
    // =========================================================================
    Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');
    Route::put('/agenda/{id}', [AgendaController::class, 'update'])->name('agenda.update');
    Route::delete('/agenda/{id}', [AgendaController::class, 'destroy'])->name('agenda.destroy');

    // =========================================================================
    // FITUR DOKUMENTASI 
    // =========================================================================
    Route::resource('dokumentasi', DokumentasiController::class);

    // =========================================================================
    // FITUR AKUMULASI 
    // =========================================================================
    Route::resource('akumulasi', AkumulasiController::class);

    // =========================================================================
    // 9. FITUR KHUSUS SUPERADMIN
    // =========================================================================
    Route::middleware([IsSuperadmin::class])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    });

});

