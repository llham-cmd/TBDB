<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Foto - Taman Indah Fotografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #FAF8F5;
            --green-dark: #2B5B3F;
            --green-hover: #214731;
            --sage-card: #D8E4D6;
            --text-dark: #1A1F1C;
            --text-muted: #646E68;
            --border-soft: #E5E7E3;
        }

        body {
            background-color: var(--bg-cream);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        .navbar-custom {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-soft);
            padding: 16px 0;
        }

        .brand-logo {
            font-size: 1.15rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }

        .brand-logo span {
            color: var(--green-dark);
        }

        .nav-links-center .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.92rem;
            padding: 6px 16px;
            transition: color 0.2s;
        }

        .nav-links-center .nav-link:hover,
        .nav-links-center .nav-link.active {
            color: var(--green-dark);
            font-weight: 600;
        }

        .btn-profil {
            background-color: #F4F5F3;
            border: 1px solid var(--border-soft);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.88rem;
            padding: 8px 22px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-profil:hover {
            background-color: #EAECE8;
            color: var(--green-dark);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 28px;
        }

        .filter-btn {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.88rem;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .filter-btn:hover {
            border-color: var(--green-dark);
            color: var(--green-dark);
        }

        .filter-btn.active {
            background-color: var(--green-dark);
            border-color: var(--green-dark);
            color: #FFFFFF;
        }

        .search-input {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            width: 240px;
            color: var(--text-dark);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--green-dark);
            box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.12);
        }

        .masonry-grid {
            column-count: 4;
            column-gap: 20px;
        }

        @media (max-width: 992px) {
            .masonry-grid { column-count: 2; }
        }

        @media (max-width: 576px) {
            .masonry-grid { column-count: 1; }
            .search-input { width: 100%; margin-top: 12px; }
        }

        .portfolio-card {
            break-inside: avoid;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            background-color: var(--sage-card);
            position: relative;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            cursor: pointer;
        }

        .portfolio-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(27, 59, 43, 0.1);
        }

        .portfolio-card img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: cover;
        }

        .portfolio-placeholder {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5D6E62;
            font-size: 0.85rem;
            font-weight: 500;
            background-color: var(--sage-card);
        }

        .portfolio-card:nth-child(4n+1) .portfolio-placeholder { height: 220px; }
        .portfolio-card:nth-child(4n+2) .portfolio-placeholder { height: 280px; }
        .portfolio-card:nth-child(4n+3) .portfolio-placeholder { height: 200px; }
        .portfolio-card:nth-child(4n+4) .portfolio-placeholder { height: 260px; }

        .portfolio-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(24, 58, 42, 0.85) 0%, transparent 60%);
            opacity: 0;
            transition: opacity 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 16px;
            color: #FFFFFF;
        }

        .portfolio-card:hover .portfolio-overlay {
            opacity: 1;
        }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand-logo">
                Taman <span>Indah</span> Fotography
            </a>

            <div class="nav-links-center d-flex align-items-center gap-2 my-2 my-md-0">
                <a href="{{ route('home') }}" class="nav-link">Beranda</a>
                <a href="{{ route('katalog.index') }}" class="nav-link active">Katalog</a>
                <a href="#" class="nav-link">Paket Layanan</a>
                <a href="#" class="nav-link">Membership</a>
                <a href="#" class="nav-link">Riwayat Pesanan</a>
            </div>

            <div>
                @auth
                    <a href="{{ auth()->user()->Role === 'admin' ? route('admin.katalog.index') : '#' }}" class="btn-profil">
                        {{ auth()->user()->Role === 'admin' ? 'Panel Admin' : 'Profil Saya' }}
                    </a>
                @else
                    <a href="/login" class="btn-profil">Profil Saya</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <h1 class="page-title">Katalog Foto</h1>
        <p class="page-subtitle">Galeri karya Taman Indah Fotografi.</p>

        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
            <div class="d-flex flex-wrap gap-2" id="categoryFilterGroup">
                <button type="button"
                        class="filter-btn {{ $kategoriAktif === 'semua' ? 'active' : '' }}"
                        data-kategori="semua">
                    Semua
                </button>
                @foreach($daftarKategori as $kat)
                    <button type="button"
                            class="filter-btn {{ (string)$kategoriAktif === (string)$kat->ID_Kategori ? 'active' : '' }}"
                            data-kategori="{{ $kat->ID_Kategori }}">
                        {{ $kat->Nama_Kategori }}
                    </button>
                @endforeach
            </div>

            <form action="{{ route('katalog.index') }}" method="GET" id="searchForm">
                <input type="hidden" name="kategori" id="inputKategori" value="{{ $kategoriAktif }}">
                <input type="text"
                       name="search"
                       id="searchInput"
                       class="search-input"
                       placeholder="Cari foto"
                       value="{{ $keyword }}"
                       autocomplete="off">
            </form>
        </div>

        <div class="masonry-grid" id="katalogContainer">
            @forelse($daftarFoto as $foto)
                <div class="portfolio-card"
                     data-bs-toggle="modal"
                     data-bs-target="#previewModal"
                     data-judul="{{ $foto->Judul }}"
                     data-kategori="{{ $foto->kategori->Nama_Kategori ?? '-' }}"
                     data-deskripsi="{{ $foto->Deskripsi ?? 'Koleksi portofolio Taman Indah Fotografi.' }}"
                     data-img="{{ $foto->File_Foto ? asset('storage/' . $foto->File_Foto) : '' }}">
                    @if($foto->File_Foto)
                        <img src="{{ asset('storage/' . $foto->File_Foto) }}" alt="{{ $foto->Judul }}" loading="lazy">
                    @else
                        <div class="portfolio-placeholder">Foto portofolio</div>
                    @endif

                    <div class="portfolio-overlay">
                        <span class="badge bg-light text-dark mb-1 align-self-start" style="font-size: 0.72rem;">
                            {{ $foto->kategori->Nama_Kategori ?? '-' }}
                        </span>
                        <h6 class="mb-0 fw-bold">{{ $foto->Judul }}</h6>
                    </div>
                </div>
            @empty
                <div class="w-100 text-center py-5 text-muted">
                    Belum ada foto portofolio yang sesuai dengan pencarian atau kategori ini.
                </div>
            @endforelse
        </div>
    </main>

    <!-- Modal Pratinjau Foto -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <span class="badge rounded-pill mb-1" id="modalKategori" style="background-color: #D8E4D6; color: #1B3B2B;"></span>
                        <h5 class="modal-title fw-bold" id="modalJudul"></h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="modalImageWrapper" class="rounded-3 overflow-hidden mb-3 text-center" style="background-color: #D8E4D6;">
                        <img id="modalImg" src="" alt="" class="img-fluid d-none" style="max-height: 460px; object-fit: contain;">
                        <div id="modalPlaceholder" class="py-5 text-muted">Foto portofolio</div>
                    </div>
                    <p id="modalDeskripsi" class="text-muted mb-0"></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const searchInput   = document.getElementById('searchInput');
        const inputKategori = document.getElementById('inputKategori');
        const container     = document.getElementById('katalogContainer');

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function fetchKatalog() {
            const kategori = inputKategori.value;
            const search   = searchInput.value;
            const url      = `{{ route('katalog.index') }}?kategori=${encodeURIComponent(kategori)}&search=${encodeURIComponent(search)}`;

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(res => {
                    if (!res.data || res.data.length === 0) {
                        container.innerHTML = `<div class="w-100 text-center py-5 text-muted">Foto tidak ditemukan.</div>`;
                        return;
                    }

                    container.innerHTML = res.data.map(item => {
                        const judul     = escapeHtml(item.Judul);
                        const kategoriN = escapeHtml(item.Nama_Kategori);
                        const deskripsi = escapeHtml(item.Deskripsi ?? 'Koleksi portofolio Taman Indah Fotografi.');
                        const imgUrl    = escapeHtml(item.File_Foto_Url ?? '');

                        return `
                            <div class="portfolio-card"
                                 data-bs-toggle="modal"
                                 data-bs-target="#previewModal"
                                 data-judul="${judul}"
                                 data-kategori="${kategoriN}"
                                 data-deskripsi="${deskripsi}"
                                 data-img="${imgUrl}">
                                ${imgUrl
                                    ? `<img src="${imgUrl}" alt="${judul}" loading="lazy">`
                                    : `<div class="portfolio-placeholder">Foto portofolio</div>`
                                }
                                <div class="portfolio-overlay">
                                    <span class="badge bg-light text-dark mb-1 align-self-start" style="font-size: 0.72rem;">
                                        ${kategoriN}
                                    </span>
                                    <h6 class="mb-0 fw-bold">${judul}</h6>
                                </div>
                            </div>
                        `;
                    }).join('');
                });
        }

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                inputKategori.value = btn.dataset.kategori;
                fetchKatalog();
            });
        });

        let debounceTimer;
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetchKatalog, 300);
        });

        document.getElementById('previewModal').addEventListener('show.bs.modal', event => {
            const card = event.relatedTarget;
            document.getElementById('modalJudul').textContent     = card.dataset.judul;
            document.getElementById('modalKategori').textContent  = card.dataset.kategori;
            document.getElementById('modalDeskripsi').textContent = card.dataset.deskripsi;

            const imgEl = document.getElementById('modalImg');
            const phEl  = document.getElementById('modalPlaceholder');

            if (card.dataset.img) {
                imgEl.src = card.dataset.img;
                imgEl.classList.remove('d-none');
                phEl.classList.add('d-none');
            } else {
                imgEl.classList.add('d-none');
                phEl.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>