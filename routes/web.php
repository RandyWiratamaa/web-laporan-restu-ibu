<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Reports\ReferrerReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::get('/laporan-perujuk', [ReferrerReportController::class, 'index'])
        ->name('reports.referrers');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
