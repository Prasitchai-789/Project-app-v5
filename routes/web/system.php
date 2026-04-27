<?php

use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Support\Authorization\ModuleAccess;
use Illuminate\Support\Facades\Route;

Route::middleware(ModuleAccess::webMiddleware('system'))->group(function () {
    Route::resource('permissions', PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [PermissionController::class, 'destroy'])
        ->name('permissions.delete');

    Route::resource('roles', RoleController::class);
    Route::get('roles/{roleId}/delete', [RoleController::class, 'destroy'])
        ->name('roles.delete');
    Route::get('roles/{roleId}/give-permissions', [RoleController::class, 'addPermissionToRole'])
        ->name('roles.permissions.edit');
    Route::put('roles/{roleId}/give-permissions', [RoleController::class, 'givePermissionToRole'])
        ->name('roles.permissions.update');

    Route::resource('users', UserController::class);
    Route::get('users/{userId}/delete', [UserController::class, 'destroy'])
        ->name('users.delete');
});
