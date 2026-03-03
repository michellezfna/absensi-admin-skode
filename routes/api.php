<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KehadiranController;
use App\Http\Controllers\Api\PerizinanController;
use App\Http\Controllers\Api\WajahController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/

// ✅ Login pakai email & password dari admin
Route::post('/login', [AuthController::class, 'login']);

// ✅ Forgot Password (tidak perlu token)
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Wajib Login - Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ✅ Ambil data user login
    Route::get('/me', [AuthController::class, 'me']);

    // ✅ Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // ✅ Perizinan
    Route::post('/perizinan', [PerizinanController::class, 'store']);
    Route::get('/perizinan', [PerizinanController::class, 'index']);

    // ✅ Absensi
    Route::post('/absen/masuk', [KehadiranController::class, 'absenMasuk']);
    Route::get('/kehadiran', [KehadiranController::class, 'index']);

    // ✅ Wajah
    Route::post('/wajah', [WajahController::class, 'store']);
    Route::get('/wajah/check', [WajahController::class, 'check']);
});