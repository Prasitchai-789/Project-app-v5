<?php

use App\Http\Controllers\Api\AttendanceController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::apiMiddleware())->group(function () {
    Route::post('/attendances', [AttendanceController::class, 'store'])->name('attendances.store');
});
