<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Laporan Perujuk</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
    <main class="login-shell">
        <section class="login-art" aria-label="Informasi aplikasi">
            <a class="brand brand-light" href="{{ route('login') }}">
                <span class="brand-mark">
                    RI
                </span>
                <span>Laporan</span>
            </a>
            <div class="login-art-copy">
                <p class="eyebrow">PORTAL LAPORAN</p>
                <h1>Kelola laporan dengan lebih mudah.</h1>
                <p>Masuk untuk mengakses ringkasan dan Kebutuhan laporan Anda.</p>
            </div>
            <div class="art-orbit orbit-one"></div>
            <div class="art-orbit orbit-two"></div>
            <div class="art-orbit orbit-three"></div>
            <p class="art-footer">Akses internal &middot; Laporan</p>
        </section>
        
        <section class="login-form-panel">
            <div class="login-form-wrap">
                <img class="login-logo" src="{{ asset('images/logo panjang.png') }}" alt="RSIA Restu Ibu">
                <div class="mobile-brand brand">
                    <span>Laporan Perujuk</span>
                </div>
                <p class="eyebrow">SELAMAT DATANG</p>
                <h2>Masuk ke akun Anda</h2>
                <p class="form-intro">Gunakan ID pengguna dan password yang terdaftar.</p>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="login-form">
                    @csrf
                    <label for="id_user">ID Pengguna</label>
                    <input
                        id="id_user"
                        name="id_user"
                        type="text"
                        value="{{ old('id_user') }}"
                        autocomplete="username"
                        placeholder="Masukkan ID pengguna"
                        required
                        autofocus
                    >

                    <label for="password">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button class="button button-primary button-full" type="submit">
                        Masuk
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="login-footnote">Pastikan kredensial Anda tetap aman dan tidak dibagikan.</p>
            </div>
        </section>
    </main>
</body>
</html>
