<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\Api\IzinController;
use App\Http\Controllers\Api\CutiApiController;
use App\Http\Controllers\Api\ApijamkerjaController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\LokasiController;
use App\Http\Controllers\JamKerjaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

Route::prefix('jamkerja')->group(function () {
    Route::get('/', [ApijamkerjaController::class, 'index']);
    Route::post('/', [JamKerjaController::class, 'store']);
    Route::get('/{id}', [JamKerjaController::class, 'show']);
    Route::put('/{id}', [JamKerjaController::class, 'update']);
    Route::delete('/{id}', [JamKerjaController::class, 'destroy']);
    Route::get('/today/schedule', [JamKerjaController::class, 'getToday']);
    // Location route
});

Route::prefix('lokasi')->group(function () {
    Route::get('/', [LokasiController::class, 'index']); // Get active locations only
    Route::get('/all', [LokasiController::class, 'all']); // Get all locations
    Route::get('/{id}', [LokasiController::class, 'show']); // Get specific location
    Route::post('/check', [LokasiController::class, 'checkLocation']); // Check if coordinates are within allowed radius
});

// Protected routes - require authentication
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/reset-device', [AuthController::class, 'resetDevice']);

    // Profile routes
    Route::get('/me', [ProfileController::class, 'getProfile']);
    Route::post('/profile/update', [ProfileController::class, 'updateProfile']);
    Route::post('/profile/password', [ProfileController::class, 'updatePassword']);

    // Attendance routes
    Route::prefix('absensi')->group(function () {
        Route::post('/clock-in', [AbsensiController::class, 'clockIn']);
        Route::post('/clock-out', [AbsensiController::class, 'clockOut']);
        Route::get('/today', [AbsensiController::class, 'today']);
        Route::get('/history', [AbsensiController::class, 'history']);
        Route::get('/monthly-summary', [AbsensiController::class, 'monthlySummary']);
        Route::get('/detailed-status', [AbsensiController::class, 'getDetailedStatus']);
    });

    // Leave/absence routes
    Route::prefix('izin')->group(function () {
        Route::post('/submit', [IzinController::class, 'submit']);
        Route::get('/', [IzinController::class, 'getAll']);
        Route::get('/status', [IzinController::class, 'getByStatus']);
        Route::get('/summary', [IzinController::class, 'getSummary']);
        Route::get('/{id}', [IzinController::class, 'getDetail']);
        Route::delete('/{id}', [IzinController::class, 'cancel']);
    });

    // Cuti (Leave Request) routes
    Route::prefix('cuti')->group(function () {
        Route::get('/', [CutiApiController::class, 'index']); // Get all leave requests
        Route::get('/history', [CutiApiController::class, 'history']); // Get leave history with summary
        Route::post('/', [CutiApiController::class, 'store']); // Create new leave request
        Route::get('/statistics', [CutiApiController::class, 'statistics']); // Get statistics
        Route::get('/{id}', [CutiApiController::class, 'show']); // Get specific leave request
        Route::get('/{id}/absensi', [CutiApiController::class, 'getAbsensi']); // Get attendance records for leave
        Route::put('/{id}', [CutiApiController::class, 'update']); // Update leave request
        Route::delete('/{id}', [CutiApiController::class, 'destroy']); // Delete leave request

        // Admin routes for approval/rejection
        Route::post('/{id}/approve', [CutiApiController::class, 'approve']); // Approve leave request
        Route::post('/{id}/reject', [CutiApiController::class, 'reject']); // Reject leave request
    });
});
