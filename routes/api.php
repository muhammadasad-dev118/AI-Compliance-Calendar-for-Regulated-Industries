<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TruckController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\ComplianceController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\HealthCheckController;

Route::get('/health', [HealthCheckController::class, 'check']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('trucks', TruckController::class);
    Route::apiResource('drivers', DriverController::class);
    Route::apiResource('compliance', ComplianceController::class);
    Route::apiResource('documents', DocumentController::class);
});

