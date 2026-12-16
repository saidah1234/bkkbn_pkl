<?php

use App\Http\Controllers\BkkbnPortalController;
use Illuminate\Support\Facades\Route;

// LOGIN
Route::get('/', [BkkbnPortalController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [BkkbnPortalController::class, 'login'])
    ->name('login.submit');

// REGISTER
Route::get('/register', [BkkbnPortalController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [BkkbnPortalController::class, 'register'])
    ->name('register.submit');

// FORGOT PASSWORD
Route::get('/forgot', [BkkbnPortalController::class, 'showForgot'])
    ->name('forgot');

Route::post('/forgot', [BkkbnPortalController::class, 'resetPassword'])
    ->name('forgot.submit');

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/tengah', [BkkbnPortalController::class, 'tengah'])
        ->name('halaman.tengah');

    // PENDAFTARAN
    Route::post('/pendaftaran', [BkkbnPortalController::class, 'storePendaftaran'])
        ->name('pendaftaran.store');

    // UPDATE DATA PENDAFTARAN (ADMIN)
    Route::put('/admin/pendaftaran/{pendaftaran}', [BkkbnPortalController::class, 'updatePendaftaran'])
        ->name('pendaftaran.update');

    // UPDATE STATUS
    Route::patch('/pendaftaran/{pendaftaran}/status', [BkkbnPortalController::class, 'updateStatus'])
        ->name('pendaftaran.status');

    // HAPUS DATA UTAMA
    Route::delete('/admin/pendaftaran/hapus', [BkkbnPortalController::class, 'deletePendaftaran'])
        ->name('pendaftaran.delete');

    // UPLOAD EXCEL
    Route::get('/admin/impor', [BkkbnPortalController::class, 'showImport'])
        ->name('impor.index');

    Route::post('/admin/impor', [BkkbnPortalController::class, 'storeImport'])
        ->name('impor.upload');

    // HALAMAN DATA IMPOR
    Route::get('/admin/data-impor', [BkkbnPortalController::class, 'showDataImpor'])
        ->name('impor.data');

    // UPDATE DATA IMPOR
    Route::put('/admin/data-impor/{id}', [BkkbnPortalController::class, 'updateDataImpor'])
        ->name('data-impor.update');

    // PINDAHKAN DATA TERPILIH
    Route::post('/admin/data-impor/pindahkan', [BkkbnPortalController::class, 'confirmImport'])
        ->name('impor.confirm');

    // HAPUS DATA IMPOR
    Route::delete('/admin/data-impor/hapus', [BkkbnPortalController::class, 'deleteDataImpor'])
        ->name('impor.delete');

    // LOGOUT
    Route::post('/keluar', [BkkbnPortalController::class, 'keluar'])
        ->name('keluar');

    // HALAMAN AKHIR
    Route::get('/akhir', [BkkbnPortalController::class, 'akhir'])
        ->name('halaman.akhir');
});