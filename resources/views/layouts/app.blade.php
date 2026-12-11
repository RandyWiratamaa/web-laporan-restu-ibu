<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Laporan RSIA Restu Ibu</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/3.1.6/css/dataTables.tailwindcss.min.css">
    {{-- styling datatables --}}
    <style>
        .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            width: 250px;
        }

        /* DataTables v2.x */
        .dt-search input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
        }

        .dt-container .dt-paging {
            display: flex;
            gap: 4px;
            align-items: center;
            float: right;
        }

        /* Individual buttons */
        .dt-container .dt-paging .dt-paging-button {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
        }

        /* Active page button */
        .dt-container .dt-paging .dt-paging-button.current {
            background: #2563eb;
            color: #ffffff !important;
            border-color: #2563eb;
        }

        /* Hover state */
        .dt-container .dt-paging .dt-paging-button:hover:not(.disabled) {
            background: #f3f4f6;
            color: #111827 !important;
        }
    </style>

</head>
<body class="app-page">
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark">LP</span>
                <span>Laporan RSIA Restu Ibu</span>
            </a>

            <p class="sidebar-label">MENU ADMINISTRATOR</p>
            <nav class="sidebar-nav" aria-label="Menu utama">
                <a
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    href="{{ route('dashboard') }}"
                    @if (request()->routeIs('dashboard')) aria-current="page" @endif
                >
                    <span class="nav-icon" aria-hidden="true">01</span>
                    <span>Dashboard</span>
                </a>
                <a
                    class="nav-link {{ request()->routeIs('reports.referrers') ? 'active' : '' }}"
                    href="{{ route('reports.referrers') }}"
                    @if (request()->routeIs('reports.referrers')) aria-current="page" @endif
                >
                    <span class="nav-icon" aria-hidden="true">02</span>
                    <span>Laporan Rujukan BPJS</span>
                </a>
                @php($isVisitReportActive = request()->routeIs('reports.kunjungan-rajal'))
                <div class="nav-dropdown {{ $isVisitReportActive ? 'active' : '' }}">
                    <button
                        class="nav-link nav-dropdown-toggle"
                        type="button"
                        aria-expanded="{{ $isVisitReportActive ? 'true' : 'false' }}"
                        aria-controls="visit-report-menu"
                    >
                        <span class="nav-icon" aria-hidden="true">03</span>
                        <span>Laporan Kunjungan</span>
                        <span class="nav-chevron" aria-hidden="true"></span>
                    </button>
                    <div class="nav-submenu" id="visit-report-menu" @if (!$isVisitReportActive) hidden @endif>
                        <a
                            class="nav-submenu-item"
                            href="{{ route('reports.kunjungan-rajal') }}"
                            @if ($isVisitReportActive) aria-current="page" @endif
                        >Rawat Jalan</a>
                        <a class="nav-submenu-item" href="{{ route('reports.kunjungan-ranap') }}" @if (request()->routeIs('reports.kunjungan-ranap')) aria-current="page" @endif>Rawat Inap</a>
                    </div>
                </div>
                <a
                    class="nav-link {{ request()->routeIs('reports.waktu-tunggu-ralan') ? 'active' : '' }}"
                    href="{{ route('reports.waktu-tunggu-ralan') }}"
                    @if (request()->routeIs('reports.waktu-tunggu-ralan')) aria-current="page" @endif
                >
                    <span class="nav-icon" aria-hidden="true">04</span>
                    <span>Laporan Waktu Tunggu Ralan</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="user-card">
                    <span class="avatar">{{ strtoupper(substr((string) $namaPegawai, 0, 1)) }}</span>
                    <span class="user-meta">
                        <strong>{{ $namaPegawai }}</strong>
                        <small>Administrator</small>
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
                    <p class="topbar-kicker">PANEL ADMINISTRATOR</p>
                    <p class="topbar-title">@yield('page_heading', 'Ringkasan')</p>
                </div>
                <div class="topbar-user">
                    <span class="status-dot"></span>
                    <span>{{ $namaPegawai }}</span>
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

        const visitReportToggle = document.querySelector('.nav-dropdown-toggle');
        const visitReportMenu = document.querySelector('#visit-report-menu');

        visitReportToggle.addEventListener('click', () => {
            const isExpanded = visitReportToggle.getAttribute('aria-expanded') === 'true';
            visitReportToggle.setAttribute('aria-expanded', String(!isExpanded));
            visitReportMenu.hidden = isExpanded;
        });
    </script>
</body>
</html>
