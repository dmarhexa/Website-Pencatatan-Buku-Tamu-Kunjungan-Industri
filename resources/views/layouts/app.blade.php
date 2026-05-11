<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Buku Tamu') — Kunjungan Industri</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap"
        rel="stylesheet">
    <style>
        /* ===================================================
           VARIABLES
        =================================================== */
        :root {
            --ink: #0f0e0c;
            --paper: #f5f0e8;
            --cream: #ede7d9;
            --accent: #c8622a;
            --accent-dk: #9e4b1e;
            --gold: #c9a84c;
            --teal: #2a7c6f;
            --teal-lt: #e0f0ed;
            --danger: #b03030;
            --warn: #b07a10;
            --muted: #7a7060;
            --border: #d4cbba;
            --shadow: 0 2px 12px rgba(15, 14, 12, .10);
            --radius: 4px;
            --radius-lg: 8px;
            --sw: 240px;
            /* sidebar width */
        }

        /* ===================================================
           RESET
        =================================================== */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            font-size: 15px;
            line-height: 1.6;
        }

        /* ===================================================
           SIDEBAR — fixed, lebar tetap 240px
        =================================================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sw);
            /* tepat 240px, tidak berubah */
            height: 100vh;
            background: var(--ink);
            border-right: 3px solid var(--accent);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 500;
        }

        /* Brand */
        .sidebar-brand {
            padding: 28px 24px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: var(--accent);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
        }

        .sidebar-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }

        .sidebar-brand p {
            font-size: .68rem;
            color: var(--gold);
            letter-spacing: .1em;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            padding: 16px 0 8px;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, .06);
            margin: 8px 0;
        }

        .nav-label {
            display: block;
            font-size: .62rem;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .28);
            padding: 0 24px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 24px;
            color: rgba(255, 255, 255, .60);
            text-decoration: none;
            font-size: .875rem;
            transition: all .18s;
            border-left: 3px solid transparent;
            white-space: nowrap;
            overflow: hidden;
        }

        .nav-link:hover {
            color: #fff;
            background: rgba(200, 98, 42, .10);
            border-left-color: rgba(200, 98, 42, .45);
        }

        .nav-link.active {
            color: #fff;
            background: rgba(200, 98, 42, .16);
            border-left-color: var(--accent);
        }

        .nav-icon {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Footer */
        .sidebar-footer {
            padding: 14px 24px;
            border-top: 1px solid rgba(255, 255, 255, .06);
            font-size: .70rem;
            color: rgba(255, 255, 255, .22);
            line-height: 1.6;
            flex-shrink: 0;
        }

        /* ===================================================
           MAIN — margin-left = lebar sidebar
        =================================================== */
        .main {
            margin-left: var(--sw);
            /* dorong ke kanan sejauh sidebar */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===================================================
           TOPBAR
        =================================================== */
        .topbar {
            background: var(--cream);
            border-bottom: 1px solid var(--border);
            padding: 12px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: sticky;
            top: 0;
            z-index: 400;
        }

        .topbar-breadcrumb {
            font-size: .80rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-breadcrumb a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }

        .topbar-breadcrumb a:hover {
            text-decoration: underline;
        }

        .sep {
            opacity: .35;
        }

        .topbar-date {
            font-size: .80rem;
            color: var(--muted);
            font-style: italic;
            white-space: nowrap;
        }

        /* ===================================================
           PAGE CONTENT
        =================================================== */
        .page-content {
            flex: 1;
            padding: 36px;
        }

        /* ===================================================
           PAGE HEADER
        =================================================== */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border);
            position: relative;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--accent);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 900;
            color: var(--ink);
            line-height: 1.1;
        }

        .page-subtitle {
            font-size: .85rem;
            color: var(--muted);
            margin-top: 4px;
        }

        /* ===================================================
           FLASH MESSAGES
        =================================================== */
        .flash {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: var(--radius);
            margin-bottom: 24px;
            font-size: .9rem;
            border: 1px solid;
            animation: slideDown .3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .flash-success {
            background: #e8f5f0;
            border-color: #7bc8a4;
            color: #1a5c3a;
        }

        .flash-error {
            background: #fdf0f0;
            border-color: #e8a0a0;
            color: var(--danger);
        }

        .flash-icon {
            font-size: 1.2rem;
        }

        /* ===================================================
           BUTTONS
        =================================================== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: var(--radius);
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all .18s;
            white-space: nowrap;
            line-height: 1;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--accent-dk);
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .btn-secondary {
            background: var(--cream);
            color: var(--ink);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--border);
        }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: #8b2020;
        }

        .btn-teal {
            background: var(--teal);
            color: #fff;
        }

        .btn-teal:hover {
            background: #1d5e53;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: .80rem;
        }

        .btn-icon {
            padding: 8px 10px;
        }

        /* ===================================================
           CARDS
        =================================================== */
        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 16px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--cream);
        }

        .card-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .card-body {
            padding: 24px;
        }

        /* ===================================================
           STATS GRID
        =================================================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .stat-card.total::before {
            background: var(--ink);
        }

        .stat-card.hadir::before {
            background: var(--teal);
        }

        .stat-card.batal::before {
            background: var(--danger);
        }

        .stat-card.pending::before {
            background: var(--gold);
        }

        .stat-icon {
            font-size: 1.8rem;
            opacity: .8;
        }

        .stat-info .value {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 900;
            line-height: 1;
        }

        .stat-info .label {
            font-size: .72rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-top: 4px;
        }

        /* ===================================================
           TABLE
        =================================================== */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .88rem;
        }

        thead tr {
            background: var(--ink);
            color: #fff;
        }

        thead th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 500;
            font-size: .75rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .15s;
        }

        tbody tr:hover {
            background: var(--cream);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }

        .td-name {
            font-weight: 500;
        }

        .td-meta {
            font-size: .80rem;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ===================================================
           BADGES
        =================================================== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 500;
        }

        .badge::before {
            content: '●';
            font-size: .5rem;
        }

        .badge-hadir {
            background: var(--teal-lt);
            color: var(--teal);
        }

        .badge-batal {
            background: #fdeaea;
            color: var(--danger);
        }

        .badge-pending {
            background: #fef9e7;
            color: var(--warn);
        }

        /* ===================================================
           ACTIONS
        =================================================== */
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ===================================================
           FILTER BAR
        =================================================== */
        .filter-bar {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            flex: 1;
            min-width: 200px;
            max-width: 360px;
        }

        .search-group .search-icon {
            padding: 0 12px;
            color: var(--muted);
        }

        .search-group input {
            border: none;
            outline: none;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            padding: 9px 12px 9px 0;
            flex: 1;
            background: transparent;
            color: var(--ink);
        }

        /* ===================================================
           FORMS
        =================================================== */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-grid .full {
            grid-column: 1 / -1;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        label {
            font-size: .82rem;
            font-weight: 500;
            color: var(--ink);
        }

        label .req {
            color: var(--accent);
            margin-left: 2px;
        }

        .form-control {
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-family: 'DM Sans', sans-serif;
            font-size: .9rem;
            color: var(--ink);
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
            outline: none;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(200, 98, 42, .12);
        }

        .form-control.is-invalid {
            border-color: var(--danger);
            background: #fff8f8;
        }

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        .invalid-feedback {
            font-size: .80rem;
            color: var(--danger);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .invalid-feedback::before {
            content: '⚠ ';
        }

        .form-hint {
            font-size: .78rem;
            color: var(--muted);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            padding-top: 8px;
        }

        /* ===================================================
           DETAIL VIEW
        =================================================== */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .detail-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }

        .detail-item:nth-child(odd) {
            border-right: 1px solid var(--border);
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-label {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: .95rem;
            color: var(--ink);
        }

        /* ===================================================
           PAGINATION
        =================================================== */
        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 24px;
            border-top: 1px solid var(--border);
            background: var(--cream);
            font-size: .82rem;
            color: var(--muted);
        }

        .pagination-links {
            display: flex;
            gap: 4px;
        }

        .pagination-links a,
        .pagination-links span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            text-decoration: none;
            color: var(--ink);
            font-size: .82rem;
            transition: all .15s;
        }

        .pagination-links a:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .pagination-links span.active {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .pagination-links span:not(.active) {
            cursor: default;
            opacity: .4;
        }

        /* ===================================================
           EMPTY STATE
        =================================================== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-state .empty-icon {
            font-size: 3rem;
            margin-bottom: 12px;
            opacity: .4;
        }

        .empty-state p {
            font-size: .9rem;
        }

        /* ===================================================
           RESPONSIVE
        =================================================== */
        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 860px) {
            :root {
                --sw: 56px;
            }

            /* Sembunyikan teks sidebar, tampilkan icon saja */
            .sidebar-brand h1,
            .sidebar-brand p,
            .nav-link>span:not(.nav-icon),
            .nav-label,
            .sidebar-footer {
                display: none;
            }

            .sidebar-brand {
                padding: 14px 6px;
                display: flex;
                justify-content: center;
            }

            .brand-icon {
                margin: 0;
            }

            .nav-link {
                padding: 14px;
                justify-content: center;
            }

            .page-content {
                padding: 20px;
            }

            .page-title {
                font-size: 1.6rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @stack('styles')
</head>

<body>

    {{-- =====================================================
     SIDEBAR  (position: fixed, lebar tepat 240px)
====================================================== --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">📋</div>
            <h1>Buku Tamu<br>Digital</h1>
            <p>Kunjungan Industri</p>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-label">Menu Utama</span>

            <a href="{{ route('pengunjung.index') }}"
                class="nav-link {{ request()->routeIs('pengunjung.index') ? 'active' : '' }}">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('pengunjung.create') }}"
                class="nav-link {{ request()->routeIs('pengunjung.create') ? 'active' : '' }}">
                <span class="nav-icon">✏️</span>
                <span>Tambah Pengunjung</span>
            </a>

            <div class="sidebar-divider"></div>
            <span class="nav-label">Filter Cepat</span>

            <a href="{{ route('pengunjung.index') }}?status=hadir"
                class="nav-link {{ request('status') === 'hadir' ? 'active' : '' }}">
                <span class="nav-icon">✅</span>
                <span>Data Hadir</span>
            </a>

            <a href="{{ route('pengunjung.index') }}?status=pending"
                class="nav-link {{ request('status') === 'pending' ? 'active' : '' }}">
                <span class="nav-icon">⏳</span>
                <span>Data Pending</span>
            </a>

            <a href="{{ route('pengunjung.index') }}?status=batal"
                class="nav-link {{ request('status') === 'batal' ? 'active' : '' }}">
                <span class="nav-icon">❌</span>
                <span>Data Batal</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div>© 2025 Sistem Buku Tamu</div>
            <div>v1.0 — Laravel 11</div>
        </div>

    </aside>

    {{-- =====================================================
     MAIN  (margin-left sama dengan lebar sidebar)
====================================================== --}}
    <div class="main">

        <div class="topbar">
            <div class="topbar-breadcrumb">
                <a href="{{ route('pengunjung.index') }}">🏠 Beranda</a>
                @hasSection('breadcrumb')
                    <span class="sep">›</span>
                    @yield('breadcrumb')
                @endif
            </div>
            <div class="topbar-date">
                {{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            </div>
        </div>

        <div class="page-content">

            @if (session('success'))
                <div class="flash flash-success">
                    <span class="flash-icon">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flash flash-error">
                    <span class="flash-icon">❌</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>

    </div>

    @stack('scripts')
</body>

</html>
