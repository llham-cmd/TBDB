<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Taman Indah Fotografi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #183A2A;
            --bg-cream: #FAF8F5;
            --btn-green: #2B5B3F;
            --btn-green-hover: #204630;
            --sage-placeholder: #D8E4D6;
            --text-dark: #1A1F1C;
            --border-soft: #E5E7E3;
        }

        body {
            background-color: var(--bg-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            margin: 0;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #E2ECE6;
            padding: 28px 18px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar-logo-box {
            background-color: #FFFFFF;
            border-radius: 22px;
            width: 145px;
            height: 145px;
            margin: 0 auto 32px auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .sidebar-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 6px;
        }

        .sidebar-menu a {
            display: block;
            padding: 11px 16px;
            border-radius: 10px;
            color: #DCE6E0;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar-menu a:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .sidebar-menu a.active {
            background: linear-gradient(90deg, #436655 0%, #2B4C3C 100%);
            color: #FFFFFF;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-footer a,
        .btn-sidebar-logout {
            display: block;
            width: 100%;
            text-align: left;
            padding: 10px 16px;
            border-radius: 10px;
            color: #BFD1C6;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            background: transparent;
            border: none;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar-footer a:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }

        .btn-sidebar-logout {
            color: #F4B4B4;
            font-weight: 600;
        }

        .btn-sidebar-logout:hover {
            background-color: rgba(220, 53, 69, 0.2);
            color: #FFFFFF;
        }

        .main-content {
            flex-grow: 1;
            padding: 36px 42px;
        }

        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-dark);
        }

        .btn-primary-green {
            background-color: var(--btn-green);
            border: none;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .btn-primary-green:hover {
            background-color: var(--btn-green-hover);
            color: #FFFFFF;
        }

        .btn-outline-green {
            background-color: #FFFFFF;
            border: 1px solid var(--btn-green);
            color: var(--btn-green);
            font-weight: 600;
            font-size: 0.88rem;
            padding: 9px 18px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .btn-outline-green:hover {
            background-color: #EFF4F0;
            color: var(--btn-green);
        }

        .card-panel {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 22px;
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .sidebar { width: 100%; }
            .main-content { padding: 24px 18px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="admin-wrapper">
    <aside class="sidebar">
        <div>
            <div class="sidebar-logo-box">
                <img src="{{ asset('images/logo-taman-indah.png') }}"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                     alt="Logo Taman Indah Fotografi">
                <div style="display:none; color:#183A2A;">
                    <div style="font-size: 1.6rem;">📷</div>
                    <strong style="font-size: 0.85rem; letter-spacing: 0.04em;">TAMAN INDAH</strong>
                    <div style="font-size: 0.65rem; font-weight: 600;">• FOTOGRAFI •</div>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li>
                    <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.katalog.index') }}"
                       class="{{ request()->routeIs('admin.katalog.*') ? 'active' : '' }}">
                        Kelola Katalog
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.paket.index') }}"
                       class="{{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
                        Kelola Paket
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.jadwal.index') ? route('admin.jadwal.index') : '#' }}"
                       class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                        Kalender Jadwal
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.pesanan.index') ? route('admin.pesanan.index') : '#' }}"
                       class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
                        Kelola Pesanan
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.membership.index') ? route('admin.membership.index') : '#' }}"
                       class="{{ request()->routeIs('admin.membership.*') ? 'active' : '' }}">
                        Kelola Membership
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.laporan.index') ? route('admin.laporan.index') : '#' }}"
                       class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        Laporan
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.profil.index') ? route('admin.profil.index') : '#' }}"
                       class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                        Profil Akun
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <a href="{{ route('home') }}">&larr; Kembali ke Website</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-sidebar-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>