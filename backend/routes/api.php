<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\DeviceExportController;
use App\Http\Controllers\RepairController;
use Illuminate\Support\Facades\Route;

// Maksimal 6 percobaan login per menit.
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', DashboardController::class);

    // Harus di atas apiResource. Kalau tidak, "export" dianggap sebagai {device}.
    Route::get('/devices/export', DeviceExportController::class);
    Route::apiResource('devices', DeviceController::class)->except('destroy');
    Route::post('/devices/{device}/repairs', [RepairController::class, 'store']);
    Route::patch('/repairs/{repair}', [RepairController::class, 'update']);
});
