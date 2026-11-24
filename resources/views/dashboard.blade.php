@extends('layouts.app')

@section('title', 'Ringkasan')
@section('page_heading', 'Ringkasan')

@section('content')
    <div class="welcome-banner">
        <div>
            <p class="eyebrow">DASHBOARD</p>
            <h1>Selamat datang.</h1>
            <p>Pilih menu di samping untuk mulai melihat laporan.</p>
        </div>
        <div class="welcome-decoration" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>
    </div>

    <section class="section-block">
        <div class="section-heading">
            <div>
                <p class="eyebrow">AKSES CEPAT</p>
                <h2>Menu laporan</h2>
            </div>
        </div>
        <a class="report-card" href="{{ route('reports.referrers') }}">
            <span class="report-card-icon" aria-hidden="true">01</span>
            <span class="report-card-copy">
                <strong>Laporan asal rujukan BPJS</strong>
                <small>Buka Laporan</small>
            </span>
            <span class="report-card-arrow" aria-hidden="true">&rarr;</span>
        </a>
    </section>
@endsection
