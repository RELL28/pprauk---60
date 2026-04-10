<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.landingpage');
});

Route::get('/Login', function () {
    return view('page.login');
});
Route::post('/Login', [AuthController::class, 'Login'])->name('login');

Route::middleware(['auth', UserMiddleware::class])->group(function() {

    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboardsiswa');

    });

});

Route::middleware(['auth', AdminMiddleware::class])->group(function() {

        Route::get('/admin/dashboard',[AuthController::class,'dashboard'])->name('dashboard');
        Route::resource('/admin', AdminController::class);
    Route::post('/Logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/landingpage',[AuthController::class, 'landingpage' ])->name('landingpage');

});
