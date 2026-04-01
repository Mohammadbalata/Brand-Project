<?php

use App\Http\Controllers\FieldTaskDownloadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('filament.dashboard.pages.governance-dashboard');
});

Route::get('/field-tasks/{fieldTask}/download', [FieldTaskDownloadController::class, 'download'])
    ->name('field-tasks.download');
