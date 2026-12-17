<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Taman Indah Fotography')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg-cream: #FAF8F5;
            --navbar-bg: #F8F7F4;
            --primary-dark: #183A2A;
            --btn-green: #2B5B3F;
            --btn-green-hover: #204630;
            --sage-soft: #D8E4D6;
            --text-dark: #1A1F1C;
            --text-muted: #5F6862;
            --border-soft: #E5E7E3;
        }

        body {
            background-color: var(--bg-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            margin: 0;
        }

        /* Navbar */
        .site-navbar {
            background-color: var(--navbar-bg);
            border-bottom: 1px solid #ECEAE4;
            padding: 16px 0;
        }

        .brand-logo-text {
            font-size: 1.15rem;
            font-weight: 800;
            text-decoration: none;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }

        .brand-logo-text span {
            color: var(--btn-green);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--btn-green);
        }

        .nav-links a.active {
            color: var(--btn-green);
            font-weight: 600;
        }

        .btn-profil {
            background-color: #F6F6F3;
            border: 1px solid #DCDFE2;
            color: var(--text-dark);
            font-weight: 700;
            font-size: 0.86rem;
            padding: 9px 22px;
            border-radius: 9px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .btn-profil:hover {
            background-color: #ECEEE9;
            color: var(--text-dark);
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
        }
    </style>

    {{-- Tempat untuk CSS khusus tiap halaman --}}
    @stack('styles')
</head>

<body>

    <nav class="site-navbar">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand-logo-text">
                Taman <span>Indah</span> Fotography
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}" 
                    class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('katalog.index') }}"
                    class="{{ request()->routeIs('katalog.*') ? 'active' : '' }}">Katalog</a>
                <a href="{{ route('paket.index') }}"
                    class="{{ request()->routeIs('paket.*') || request()->routeIs('pemesanan.*') ? 'active' : '' }}">Paket
                    Layanan</a>
                <a href="{{ route('membership.index') }}"
                    class="{{ request()->routeIs('membership.*') ? 'active' : '' }}">Membership</a>
                <a href="{{ route('riwayat.index') }}"
                    class="{{ request()->routeIs('riwayat.*') ? 'active' : '' }}">Riwayat Pesanan</a>
            </div>

            <div>
                @auth
                    <a href="{{ auth()->user()->Role === 'admin' ? route('admin.paket.index') : '#' }}" class="btn-profil">
                        {{ auth()->user()->Role === 'admin' ? 'Panel Admin' : 'Profil Saya' }}
                    </a>
                @else
                    <a href="/login" class="btn-profil">Profil Saya</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">
        {{-- Tempat konten utama tiap halaman --}}
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Tempat untuk JavaScript khusus tiap halaman --}}
    @stack('scripts')
</body>

</html>