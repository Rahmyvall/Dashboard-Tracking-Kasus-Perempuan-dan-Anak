<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JenisKekerasanApiController;
use App\Http\Controllers\Api\KasusApiController;
use App\Http\Controllers\Api\StatusKasusController;
use App\Http\Controllers\Api\KorbanController;
use App\Http\Controllers\PelakuController;
use App\Http\Controllers\Api\TimelineKasusController;
use App\Http\Controllers\Api\PendampinganController;
use App\Http\Controllers\Api\DokumenKasusApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route di sini otomatis menggunakan prefix /api
| dan middleware "api"
|--------------------------------------------------------------------------
*/

// Test API
Route::get('/ping', function () {
    return response()->json([
        'status' => true,
        'message' => 'API is running'
    ]);
});

// REST API Master & Transaksi
Route::apiResource('jenis-kekerasan', JenisKekerasanApiController::class);
Route::apiResource('status-kasus', StatusKasusController::class);
Route::apiResource('kasus', KasusApiController::class);
Route::apiResource('korban', KorbanController::class);
Route::apiResource('pelaku', PelakuController::class);
Route::apiResource('timeline-kasus', TimelineKasusController::class);
Route::apiResource('pendampingan', PendampinganController::class);

// ✅ REST API Dokumen Kasus
Route::apiResource('dokumen-kasus', DokumenKasusApiController::class);

// Optional: download file dokumen
Route::get(
    'dokumen-kasus/{id}/download',
    [DokumenKasusApiController::class, 'download']
)->name('dokumen-kasus.download');

// Optional: endpoint list enum jenis
Route::get(
    'pendampingan-meta/jenis',
    [PendampinganController::class, 'jenisList']
);