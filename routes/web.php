<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route; // HANYA PAKAI YANG INI

// 1. Landing Page
Route::get('/', function () {
    return view('layouts.landingpage');
})->name('index');

// 2. Login Routes
Route::get('/Login', function () {
    return view('page.login');
})->name('login');

// Gunakan format array yang konsisten
Route::post('/Login', [AuthController::class, 'Login']);

// 3. User (Siswa) Routes
Route::middleware(['auth', UserMiddleware::class])->group(function() {
    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboardsiswa');
    })->name('siswa.dashboard');
});

// 4. Admin Routes
Route::middleware(['auth', AdminMiddleware::class])->group(function() {
    Route::get('/admin/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::resource('/admin', AdminController::class);
    Route::post('/Logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/landingpage', [AuthController::class, 'landingpage'])->name('landingpage');
});
