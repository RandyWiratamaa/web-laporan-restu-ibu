<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Laporan RSIA Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="app-page">
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">LP</span>
                <span>Laporan RSIA Restu Ibu</span>
            </a>

            <p class="sidebar-label">MENU UTAMA</p>
            <nav class="sidebar-nav" aria-label="Menu utama">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <span class="nav-icon" aria-hidden="true">01</span>
                    <span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('reports.referrers') ? 'active' : '' }}" href="{{ route('reports.referrers') }}">
                    <span class="nav-icon" aria-hidden="true">02</span>
                    <span>Laporan Rujukan BPJS</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="user-card">
                    <span class="avatar">{{ strtoupper(substr((string) auth()->user()->id_user, 0, 1)) }}</span>
                    <span class="user-meta">
                        <strong>Nama Pengguna</strong>
                        <small>Pengguna</small>
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">
                        <span aria-hidden="true">&larr;</span>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <button class="menu-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                    <span></span><span></span><span></span>
                </button>
                <div>
                    <p class="topbar-kicker">PORTAL LAPORAN</p>
                    <p class="topbar-title">@yield('page_heading', 'Ringkasan')</p>
                </div>
                <div class="topbar-user">
                    <span class="status-dot"></span>
                    <span>{{ auth()->user()->id_user }}</span>
                </div>
            </header>

            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const sidebar = document.querySelector('#sidebar');

        menuToggle.addEventListener('click', () => {
            const isOpen = sidebar.classList.toggle('sidebar-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
    </script>
</body>
</html>
