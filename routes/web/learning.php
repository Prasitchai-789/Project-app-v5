<?php

use App\Http\Controllers\Learning\VideoController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('learning'))->group(function () {
    Route::get('/learning', [VideoController::class, 'learning'])->name('learning');
    Route::get('/learning/form', [VideoController::class, 'learningForm'])->name('learning.form');
    Route::get('/learning/palm', [VideoController::class, 'learningPalm'])->name('learning.palm');
});
