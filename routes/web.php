<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Reports\ReferrerReportController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $visitCounts = DB::table('reg_periksa')
            ->selectRaw('status_lanjut, COUNT(*) as total')
            ->whereIn('status_lanjut', ['Ralan', 'Ranap'])
            ->groupBy('status_lanjut')
            ->pluck('total', 'status_lanjut');
        $totalVisits = DB::table('reg_periksa')->count();
        $totalReferrals = DB::table('pasien')
            ->join('reg_periksa', 'pasien.no_rkm_medis', '=', 'reg_periksa.no_rkm_medis')
            ->join('rujuk_masuk', 'reg_periksa.no_rawat', '=', 'rujuk_masuk.no_rawat')
            ->count();

        return view('dashboard', compact('visitCounts', 'totalVisits', 'totalReferrals'));
    })->name('dashboard');
    // Laporan Rujukan BPJS
    Route::get('/laporan-perujuk', [ReferrerReportController::class, 'index'])
        ->name('reports.referrers');
    Route::get('/laporan-perujuk/export-pdf', [ReferrerReportController::class, 'exportPdf'])
        ->name('reports.referrers.pdf');
    // Laporan Kunjungan Rawat Jalan
    Route::get('/laporan-kunjungan-rajal', [ReferrerReportController::class, 'kunjungan_rajal'])
        ->name('reports.kunjungan-rajal');
    Route::get('/laporan-kunjungan-rajal/export-pdf', [ReferrerReportController::class, 'exportKunjunganRajalPdf'])
        ->name('reports.kunjungan-rajal.pdf');
    // Laporan Kunjungan Rawat Inap
    Route::get('/laporan-kunjungan-ranap', [ReferrerReportController::class, 'kunjungan_ranap'])
        ->name('reports.kunjungan-ranap');
    Route::get('/laporan-kunjungan-ranap/export-pdf', [ReferrerReportController::class, 'exportKunjunganRanapPdf'])
        ->name('reports.kunjungan-ranap.pdf');
    // Laporan Waktu Tunggu Rawat Jalan
    Route::get('/laporan-waktu-tunggu-ralan', [ReferrerReportController::class, 'waktuTungguRalan'])
        ->name('reports.waktu-tunggu-ralan');
    Route::get('/laporan-waktu-tunggu-ralan/export-pdf', [ReferrerReportController::class, 'exportWaktuTungguRalanPdf'])
        ->name('reports.waktu-tunggu-ralan.pdf');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
