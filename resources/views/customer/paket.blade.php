<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Layanan - Taman Indah Fotography</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        }

        .btn-profil:hover {
            background-color: #ECEEE9;
            color: var(--text-dark);
        }

        .hero-title {
            font-size: 2.05rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .filter-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 30px;
        }

        .filter-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
            display: block;
        }

        .filter-control {
            height: 42px;
            border-radius: 8px;
            border: 1px solid #E0E3DF;
            font-size: 0.88rem;
            color: var(--text-dark);
            padding: 0 14px;
        }

        .btn-rekomendasi {
            height: 42px;
            background-color: var(--btn-green);
            border: none;
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 0 22px;
            border-radius: 8px;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-rekomendasi:hover {
            background-color: var(--btn-green-hover);
            color: #FFFFFF;
        }

        .paket-card {
            background-color: #FFFFFF;
            border: 1px solid #EBECE8;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .paket-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(24, 58, 42, 0.07);
        }

        .paket-cover {
            width: 100%;
            height: 195px;
            background-color: var(--sage-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .paket-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .paket-cover span {
            color: #6B786F;
            font-size: 0.82rem;
            font-weight: 500;
        }

        .paket-body {
            padding: 18px 20px 20px 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .badge-kategori {
            display: inline-block;
            align-self: flex-start;
            background-color: var(--sage-soft);
            color: var(--primary-dark);
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .paket-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .paket-desc {
            font-size: 0.84rem;
            color: var(--text-muted);
            line-height: 1.48;
            margin-bottom: 18px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .paket-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .paket-price {
            font-size: 0.96rem;
            font-weight: 800;
            color: var(--text-dark);
        }

        .btn-pesan {
            background-color: var(--btn-green);
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.84rem;
            padding: 9px 22px;
            border-radius: 8px;
        }

        .btn-pesan:hover {
            background-color: var(--btn-green-hover);
            color: #FFFFFF;
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
        }
    </style>
</head>
<body>

<nav class="site-navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="brand-logo-text">
            Taman <span>Indah</span> Fotography
        </a>

        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('katalog.index') }}">Katalog</a>
            <a href="{{ route('paket.index') }}" class="active">Paket Layanan</a>
            <a href="#">Membership</a>
            <a href="#">Riwayat Pesanan</a>
        </div>

        <a href="{{ route('admin.paket.index') }}" class="btn-profil">Profil Saya</a>
    </div>
</nav>

<main class="container py-5">
    <h1 class="hero-title">Paket Layanan</h1>
    <p class="hero-subtitle">Pilih paket fotografi sesuai kebutuhan acara Anda.</p>

    <div class="filter-card">
        <form action="{{ route('paket.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="filter-label" for="kategori">Kategori acara</label>
                <select name="kategori" id="kategori" class="form-select filter-control" onchange="this.form.submit()">
                    <option value="semua">Semua kategori</option>
                    @foreach($daftarKategori as $kat)
                        <option value="{{ $kat->ID_Kategori }}" {{ (string) $kategoriFilter === (string) $kat->ID_Kategori ? 'selected' : '' }}>
                            {{ $kat->Nama_Kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="filter-label" for="budget">Budget maksimal</label>
                <input type="number"
                       name="budget"
                       id="budget"
                       value="{{ $budgetMax }}"
                       min="0"
                       class="form-control filter-control"
                       placeholder="Rp">
            </div>

            <div class="col-6 col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-secondary" style="height: 42px; border-radius: 8px; font-weight: 600; font-size: 0.86rem;">
                    Filter Paket
                </button>
            </div>

            <div class="col-6 col-md-2 d-grid">
                <a href="{{ route('paket.rekomendasi', ['kategori' => $kategoriFilter, 'budget' => $budgetMax]) }}" class="btn-rekomendasi">
                    Rekomendasi Paket
                </a>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($daftarPaket as $paket)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="paket-card">
                    <div class="paket-cover">
                        @if($paket->Foto_Cover)
                            <img src="{{ asset('storage/' . $paket->Foto_Cover) }}" alt="{{ $paket->Nama_Paket }}">
                        @else
                            <span>Foto cover paket</span>
                        @endif
                    </div>

                    <div class="paket-body">
                        <span class="badge-kategori">
                            {{ $paket->kategori->Nama_Kategori ?? 'Umum' }}
                        </span>

                        <h2 class="paket-title">{{ $paket->Nama_Paket }}</h2>

                        <p class="paket-desc">{{ $paket->Deskripsi }}</p>

                        <div class="paket-footer">
                            <span class="paket-price">Rp {{ number_format($paket->Harga, 0, ',', '.') }}</span>
                            <a href="{{ route('paket.show', $paket->ID_Paket) }}" class="btn-pesan">Pesan</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                Tidak ada paket yang sesuai dengan filter Anda. <a href="{{ route('paket.index') }}" class="text-success fw-semibold">Reset filter</a>.
            </div>
        @endforelse
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>