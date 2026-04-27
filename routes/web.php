<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/home', function () {
        return view('home-index');
    })->name('home');
});

require __DIR__.'/web/system.php';
require __DIR__.'/web/car.php';
require __DIR__.'/web/hre.php';
require __DIR__.'/web/technician.php';
require __DIR__.'/web/user.php';
require __DIR__.'/web/learning.php';
