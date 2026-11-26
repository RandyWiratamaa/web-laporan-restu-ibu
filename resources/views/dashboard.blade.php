@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_heading', 'Dashboard Administrator')

@section('content')
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD ADMINISTRATOR</p>
            <h1>Selamat datang, {{ auth()->user()->id_user }}.</h1>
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
        <a class="report-card" href="{{ route('reports.referrers') }}">
            <span class="report-card-icon" aria-hidden="true">01</span>
            <span class="report-card-copy">
                <strong>Laporan Rujukan BPJS</strong>
                <small>Kelola dan lihat data rujukan pasien</small>
            </span>
            <span class="report-card-arrow" aria-hidden="true">&rarr;</span>
        </a>
        <a class="report-card" href="{{ route('reports.kunjungan-rajal') }}">
            <span class="report-card-icon" aria-hidden="true">02</span>
            <span class="report-card-copy">
                <strong>Laporan Kunjungan Rawat Jalan</strong>
                <small>Lihat data kunjungan pasien rawat jalan</small>
            </span>
            <span class="report-card-arrow" aria-hidden="true">&rarr;</span>
        </a>
    </section>
@endsection
