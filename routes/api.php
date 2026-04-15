<?php

use App\Http\Controllers\Api\Citizens\AuthController;
use App\Http\Controllers\Api\Citizens\CitizenProfileController;
use App\Http\Controllers\Api\Citizens\CitizenVerificationController;
use App\Http\Controllers\Api\Citizens\PasswordController;
use App\Http\Controllers\Api\Citizens\VerificationController;
use App\Http\Controllers\Api\Citizens\VerifyEmailController;
use App\Http\Controllers\Api\Citizens\VerifyPhoneController;
use App\Http\Controllers\Api\Complaints\ComplaintController;
use App\Http\Controllers\Api\ContactUs\ContactUsController;
use App\Http\Controllers\Api\DamageReports\DamageReportController;
use App\Http\Controllers\Api\Locations\LocationController;
use App\Http\Controllers\Api\Neighborhoods\NeighborhoodController;
use App\Http\Controllers\Api\NoteReplies\NoteReplyController;
use App\Models\Citizen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::get('/me', [CitizenProfileController::class, 'getCitizenProfile'])->middleware('auth:sanctum');
Route::put('/me', [CitizenProfileController::class, 'updateCitizenProfile'])->middleware('auth:sanctum');
Route::put('/current-location', [CitizenProfileController::class, 'updateCurrentLocation'])->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'citizenLogin']);
    Route::post('/complete-signup', [AuthController::class, 'completeCitizenSignup']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::prefix('verification')->group(function () {
        Route::post('/national-id', [CitizenVerificationController::class, 'verifyNationalId']);
        Route::post('/security-questions', [CitizenVerificationController::class, 'verifySecurityQuestions']);
    });
});

Route::middleware('auth:sanctum')->prefix('/damage-reports')->group(function () {
    Route::get('/', [DamageReportController::class, 'getMyDamageReports']);
    Route::get('/{damageReport}', [DamageReportController::class, 'getDamageReportById']);
    Route::post('/', [DamageReportController::class, 'createDamageReport']);
    Route::put('/{damageReport}', [DamageReportController::class, 'updateDamageReport']);
});
Route::get('/track/{reportCode}', [DamageReportController::class, 'trackDamageReport']); // public



Route::middleware('auth:sanctum')->prefix('/notes')->group(function () {
    Route::post('/{note}/reply', [NoteReplyController::class, 'store']);
});


Route::middleware('auth:sanctum')->prefix('/complaints')->group(function () {
    Route::get('/', [ComplaintController::class, 'index']);
    Route::post('/', [ComplaintController::class, 'store']);
    Route::get('/{complaint}', [ComplaintController::class, 'show']);
    Route::put('/{complaint}/close', [ComplaintController::class, 'close']);
});


Route::prefix('locations')->group(function () {
    Route::get('/governorates', [LocationController::class, 'getGovernorates']);
    Route::get('/municipalities', [LocationController::class, 'getMunicipalitiesOfGovernorat']);
    Route::get('/neighborhoods', [LocationController::class, 'getNeighborhoodsOfMunicipality']);
    Route::get('/landmarks', [LocationController::class, 'getLanmarksOfNeighborhood']);
});

Route::prefix('password')->group(function () {
    Route::post('/forgot', [PasswordController::class, 'forgotPassword'])->middleware('throttle:3,1');
    Route::post('/reset', [PasswordController::class, 'resetPassword'])->middleware('throttle:3,1');
    Route::post('/change', [PasswordController::class, 'changePassword'])->middleware('auth:sanctum');
});


Route::prefix('verify')->group(function () {
    Route::post('/email', [VerifyEmailController::class, 'verifyEmail'])->middleware('throttle:3,1');
    Route::post('/email/code', [VerifyEmailController::class, 'verifyEmailCode'])->middleware('throttle:3,1');
});

Route::prefix('otp')->group(function () {
    Route::post('/send', [VerifyPhoneController::class, 'sendCode'])->middleware('throttle:3,1');
    Route::post('/verify', [VerifyPhoneController::class, 'verifyCode'])->middleware('throttle:3,1');
});

Route::prefix('verification')->group(function () {
    Route::post('/send', [VerificationController::class, 'sendCode'])->middleware('throttle:3,1');
    Route::post('/verify', [VerificationController::class, 'verifyCode'])->middleware('throttle:3,1');
});


Route::post('/contact-us', [ContactUsController::class, 'store'])->middleware('throttle:5,1');


Route::post('/delete-citizen', function (Request $request) {
    $request->validate([
        'national_id' => 'required|string',
    ]);
    $citizen = Citizen::where('national_id', $request->national_id)->first();
    if (!$citizen) {
        return jsonResponse(false, 401, 'Not Found');
    }

    $citizen->damageReports()->delete();
    $citizen->delete();
    return jsonResponse(true, 200, 'Deleted successfully');
});
