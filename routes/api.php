<?php

use App\Http\Controllers\Api\Citizens\AuthController;
use App\Http\Controllers\Api\Citizens\CitizenVerificationController;
use App\Http\Controllers\Api\DamageReports\DamageReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {

    Route::post('/login', [AuthController::class, 'citizenLogin']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::prefix('verification')->group(function () {
        Route::post('/national-id', [CitizenVerificationController::class, 'verifyNationalId']);
        Route::post('/security-questions', [CitizenVerificationController::class, 'verifySecurityQuestions']);
    });
});



Route::middleware('auth:sanctum')->prefix('/damage-reports')->group(function () {
    Route::get('/', [DamageReportController::class, 'getMyDamageReports']);
    Route::post('/', [DamageReportController::class, 'createDamageReport']);
    Route::put('/{damageReport}', [DamageReportController::class, 'updateDamageReport']);
});
Route::get('/track/{reportCode}', [DamageReportController::class, 'trackDamageReport']); // public

// Example protected route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
