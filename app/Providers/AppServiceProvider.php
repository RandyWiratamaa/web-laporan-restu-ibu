<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function (ViewInstance $view): void {
            $nik = session('nik_pegawai');
            $namaPegawai = $nik === null
                ? null
                : DB::table('pegawai')->where('nik', $nik)->value('nama');

            $view->with('namaPegawai', $namaPegawai ?: 'Pengguna');
        });
    }
}
