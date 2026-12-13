<?php

use App\Http\Controllers\BkkbnPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BkkbnPortalController::class, 'showLogin'])->name('login');
Route::post('/login', [BkkbnPortalController::class, 'login'])->name('login.submit');

Route::get('/register', [BkkbnPortalController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [BkkbnPortalController::class, 'register'])
    ->name('register.submit');

Route::get('/register', [BkkbnPortalController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [BkkbnPortalController::class, 'register'])
    ->name('register.submit');

Route::get('/forgot', [BkkbnPortalController::class, 'showForgot'])->name('forgot');
Route::post('/forgot', [BkkbnPortalController::class, 'resetPassword'])->name('forgot.submit');

Route::middleware('auth')->group(function () {
    Route::get('/tengah', [BkkbnPortalController::class, 'tengah'])->name('halaman.tengah');
    Route::post('/pendaftaran', [BkkbnPortalController::class, 'storePendaftaran'])->name('pendaftaran.store');
    Route::patch('/pendaftaran/{pendaftaran}/status', [BkkbnPortalController::class, 'updateStatus'])->name('pendaftaran.status');
    Route::post('/keluar', [BkkbnPortalController::class, 'keluar'])->name('keluar');
});

Route::get('/akhir', [BkkbnPortalController::class, 'akhir'])->name('halaman.akhir');