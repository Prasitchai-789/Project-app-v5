<?php

use App\Http\Controllers\HRE\Employee;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('hre'))->group(function () {
    Route::get('/employee', [Employee::class, 'employee'])->name('employee');
    Route::get('/employee/dashboard', [Employee::class, 'employeeDashboard'])->name('employee.dashboard');
});
