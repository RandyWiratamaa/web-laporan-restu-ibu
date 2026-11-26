@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_heading', 'Dashboard Administrator')

@section('content')
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD ADMINISTRATOR</p>
            <h1>Selamat datang</h1>
            <p>Kelola akses dan pantau laporan RSIA Restu Ibu dari halaman ini.</p>
        </div>
        <div class="welcome-decoration" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>
    </div>

    <section class="section-block">
        <div class="section-heading">
            <div>
                <p class="eyebrow">ADMINISTRASI</p>
                <h2>Akses laporan</h2>
            </div>
        </div>
        <div class="dashboard-stat-grid">
            <article class="dashboard-stat-card dashboard-stat-total">
                <span class="dashboard-stat-label">Total Kunjungan</span>
                <strong class="dashboard-stat-value">{{ number_format($totalVisits, 0, ',', '.') }}</strong>
                <span class="dashboard-stat-caption">Seluruh registrasi pasien</span>
            </article>
            <a class="dashboard-stat-card" href="{{ route('reports.kunjungan-rajal') }}">
                <span class="dashboard-stat-label">Rawat Jalan</span>
                <strong class="dashboard-stat-value">{{ number_format($visitCounts['Ralan'] ?? 0, 0, ',', '.') }}</strong>
                <span class="dashboard-stat-caption">Lihat laporan kunjungan <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="dashboard-stat-card" href="{{ route('reports.kunjungan-ranap') }}">
                <span class="dashboard-stat-label">Rawat Inap</span>
                <strong class="dashboard-stat-value">{{ number_format($visitCounts['Ranap'] ?? 0, 0, ',', '.') }}</strong>
                <span class="dashboard-stat-caption">Lihat laporan kunjungan <span aria-hidden="true">&rarr;</span></span>
            </a>
            <a class="dashboard-stat-card" href="{{ route('reports.referrers') }}">
                <span class="dashboard-stat-label">Rujukan BPJS</span>
                <strong class="dashboard-stat-value">{{ number_format($totalReferrals, 0, ',', '.') }}</strong>
                <span class="dashboard-stat-caption">Lihat laporan rujukan <span aria-hidden="true">&rarr;</span></span>
            </a>
        </div>
    </section>
@endsection
