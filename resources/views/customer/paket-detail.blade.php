<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $paket->Nama_Paket }} - Taman Indah Fotography</title>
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

        .back-link {
            display: inline-block;
            color: var(--btn-green);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .main-cover-box {
            width: 100%;
            height: 360px;
            border-radius: 14px;
            background-color: var(--sage-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .main-cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .main-cover-box span {
            color: #6B786F;
            font-size: 0.85rem;
        }

        .sub-photo-box {
            width: 100%;
            height: 92px;
            border-radius: 10px;
            background-color: var(--sage-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6B786F;
            font-size: 0.8rem;
            overflow: hidden;
        }

        .sub-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail-card {
            background-color: #FFFFFF;
            border: 1px solid #EBECE8;
            border-radius: 14px;
            padding: 28px 30px;
        }

        .category-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--btn-green);
            margin-bottom: 6px;
        }

        .detail-title {
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .detail-price {
            font-size: 1.35rem;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .detail-desc {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .spec-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #EFEFEF;
            font-size: 0.86rem;
        }

        .spec-label {
            color: var(--text-muted);
        }

        .spec-value {
            font-weight: 700;
            color: var(--text-dark);
        }

        .btn-pesan-full {
            width: 100%;
            margin-top: 24px;
            background-color: var(--btn-green);
            border: none;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 12px 20px;
            border-radius: 9px;
            transition: background-color 0.2s;
        }

        .btn-pesan-full:hover {
            background-color: var(--btn-green-hover);
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .main-cover-box { height: 260px; }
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
    <a href="{{ route('home') }}" class="back-link">Kembali ke Paket Layanan</a>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-6">
            <div class="main-cover-box">
                @if($paket->Foto_Cover)
                    <img src="{{ asset('storage/' . $paket->Foto_Cover) }}" alt="{{ $paket->Nama_Paket }}">
                @else
                    <span>Foto cover paket</span>
                @endif
            </div>

            <div class="row g-3">
                <div class="col-4">
                    <div class="sub-photo-box">
                        @if($paket->Foto_Cover)
                            <img src="{{ asset('storage/' . $paket->Foto_Cover) }}" alt="Foto 1">
                        @else
                            Foto
                        @endif
                    </div>
                </div>
                <div class="col-4">
                    <div class="sub-photo-box">Foto</div>
                </div>
                <div class="col-4">
                    <div class="sub-photo-box">Foto</div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="detail-card">
                <div class="category-label">{{ $paket->kategori->Nama_Kategori ?? 'Umum' }}</div>
                <h1 class="detail-title">{{ $paket->Nama_Paket }}</h1>
                <div class="detail-price">Rp {{ number_format($paket->Harga, 0, ',', '.') }}</div>

                <p class="detail-desc">{!! nl2br(e($paket->Deskripsi)) !!}</p>

                <div class="spec-row">
                    <span class="spec-label">Durasi pemotretan</span>
                    <span class="spec-value">{{ $paket->Jumlah }} {{ $paket->Satuan }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Jumlah</span>
                    <span class="spec-value">{{ $paket->Jumlah }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Satuan</span>
                    <span class="spec-value">{{ $paket->Satuan }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Status</span>
                    <span class="spec-value">{{ $paket->Status_Aktif ? 'Tersedia' : 'Tidak Tersedia' }}</span>
                </div>

                <button type="button" class="btn-pesan-full" data-bs-toggle="modal" data-bs-target="#modalPesan">
                    Pesan
                </button>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalPesan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 p-2">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Konfirmasi Pilihan Paket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-muted">
                Anda memilih <strong>{{ $paket->Nama_Paket }}</strong> dengan harga
                <strong>Rp {{ number_format($paket->Harga, 0, ',', '.') }}</strong> ({{ $paket->Jumlah }} {{ $paket->Satuan }}).
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>