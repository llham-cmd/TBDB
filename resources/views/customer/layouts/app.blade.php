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

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--btn-green);
        }

        .nav-links a.active {
            font-weight: 600;
        }

        .btn-profil {
            background-color: #FFFFFF;
            border: 1px solid #DCDFE2;
            color: var(--text-dark);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 16px;
            border-radius: 9px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-profil:hover,
        .btn-profil:focus,
        .btn-profil.show {
            background-color: #EAF2E8;
            border-color: var(--btn-green);
            color: var(--primary-dark);
        }

        .dropdown-item:hover,
        .dropdown-item:focus,
        .dropdown-item:active {
            background-color: #EAF2E8 !important;
            color: var(--primary-dark) !important;
        }

        .dropdown-item.text-danger:hover,
        .dropdown-item.text-danger:focus {
            background-color: #FDECEA !important;
            color: #B02A37 !important;
        }

        /* Global override: Hilangkan warna biru bawaan Bootstrap */
        .form-control:focus,
        .form-select:focus,
        .btn:focus,
        .btn:focus-visible,
        .form-check-input:focus {
            border-color: var(--btn-green) !important;
            box-shadow: 0 0 0 0.2rem rgba(43, 91, 63, 0.2) !important;
            outline: none !important;
        }

        .form-control:hover,
        .form-select:hover {
            border-color: var(--btn-green);
            background-color: #FBFCFA;
            transition: all 0.2s ease;
        }

        .form-check-input:checked,
        input[type="radio"]:checked,
        input[type="checkbox"]:checked {
            background-color: var(--btn-green) !important;
            border-color: var(--btn-green) !important;
            accent-color: var(--btn-green) !important;
        }

        .btn-theme-green {
            background-color: var(--btn-green);
            border: 1px solid var(--btn-green);
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 18px;
            border-radius: 9px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-theme-green:hover,
        .btn-theme-green:focus {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #FFFFFF;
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
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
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

            <div class="nav-right">
                @if(session('user_id'))
                    <div class="dropdown">
                        <button class="btn dropdown-toggle d-flex align-items-center gap-2 btn-profil" type="button"
                            id="dropdownProfil" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>{{ session('user_nama', 'Profil Saya') }}</span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" aria-labelledby="dropdownProfil"
                            style="border-radius: 12px; min-width: 190px; padding: 8px;">
                            <li>
                                <a class="dropdown-item rounded-2 py-2 small fw-semibold" href="{{ route('profil.index') }}">
                                    Profil Saya
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="dropdown-item rounded-2 py-2 small fw-bold text-danger w-100 text-start">
                                        Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-theme-green">
                        Masuk
                    </a>
                @endif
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