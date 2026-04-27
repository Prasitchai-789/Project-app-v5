<?php

use App\Http\Controllers\CAR\CarController;
use App\Http\Controllers\CAR\UseCarController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('car'))->group(function () {
    Route::get('/car-request', [CarController::class, 'carRequest'])->name('car-request');
    Route::get('/car-report', [CarController::class, 'carReport'])->name('car-report');
    Route::get('/car-view/{carReportId}', [CarController::class, 'carView'])->name('car-view');
    Route::get('/use-car', [UseCarController::class, 'useCar'])->name('use-car');
});
