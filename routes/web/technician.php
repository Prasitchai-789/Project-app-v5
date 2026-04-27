<?php

use App\Http\Controllers\Technician\WorkOrderController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('technician'))->group(function () {
    Route::get('/work-order', [WorkOrderController::class, 'workOrder'])->name('work-order');
});
