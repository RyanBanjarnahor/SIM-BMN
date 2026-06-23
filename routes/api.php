<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IntegrasiApiController;
use App\Http\Controllers\Api\AuthController; // Ditambahkan

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ==========================================
// PUSAT INTEGRASI API SIM BMN (FULL SYSTEM)
// ==========================================

Route::prefix('v1')->group(function () {

    // --- API AUTHENTICATION ---
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

    // --- API DATA ---
    // 1. API Peta Persebaran Satker (GIS)
    Route::get('/satker/maps', [IntegrasiApiController::class, 'lokasiSatker']);
    
    // 2. API Widget Statistik Dashboard
    Route::get('/dashboard/statistik', [IntegrasiApiController::class, 'statistikDashboard']);
    
    // 3. API Sinkronisasi Keuangan Neraca
    Route::get('/neraca/riwayat', [IntegrasiApiController::class, 'riwayatNeraca']);

    // 4. API Pelaporan Barang (Rusak/Hilang)
    Route::get('/pelaporan', [IntegrasiApiController::class, 'dataPelaporan']);

    // 5. API Data Temuan Audit
    Route::get('/temuan', [IntegrasiApiController::class, 'dataTemuan']);
});

