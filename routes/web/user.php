<?php

use App\Http\Controllers\HRE\Employee;
use App\Http\Controllers\User\UserViewController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('user'))->group(function () {
    Route::get('/employee/leave', [Employee::class, 'employeeLeave'])->name('employee.leave');
    Route::get('/leave-form', [Employee::class, 'leaveRequestForm'])->name('leave.form');
    Route::get('/leave-list', [Employee::class, 'leaveRequestList'])->name('leave.list');
    Route::get('/employee/leave/list', [UserViewController::class, 'employeeLeaveList'])->name('employee.leave.list');
    Route::get('/employee/view/{employeeViewId}', [Employee::class, 'employeeView'])->name('employee.view');
    Route::get('/overtime-request', [UserViewController::class, 'overtimeRequest'])->name('overtime.request');
    Route::get('/overtime/user', [UserViewController::class, 'overtimeUser'])->name('overtime.user');
    Route::get('/overtime/all', [UserViewController::class, 'overtimeUserAll'])->name('overtime.all');
});
