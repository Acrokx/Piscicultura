<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EstanqueController;
use App\Http\Controllers\EspecieController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\SensorController;

Route::get('/test', function () {
    Log::info('API route accessed via test endpoint');
    return response()->json(['message' => 'API middleware habilitado y funcionando']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData']);
    Route::apiResource('estanques', EstanqueController::class);
    Route::apiResource('especies', EspecieController::class);
    Route::apiResource('lotes', LoteController::class);
    Route::apiResource('sensores', SensorController::class);
});