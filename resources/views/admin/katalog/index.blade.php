<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Katalog - Admin Taman Indah Fotografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        }

        .sidebar-footer a {
            display: block;
            padding: 10px 16px;
            border-radius: 10px;
            color: #BFD1C6;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .sidebar-footer a:hover {
            background-color: rgba(255, 255, 255, 0.08);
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
            margin-bottom: 32px;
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
            font-size: 0.9rem;
            padding: 10px 22px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .btn-primary-green:hover {
            background-color: var(--btn-green-hover);
            color: #FFFFFF;
        }

        .admin-photo-card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 12px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow 0.2s;
        }

        .admin-photo-card:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        .photo-thumb-wrapper {
            width: 100%;
            height: 165px;
            border-radius: 10px;
            overflow: hidden;
            background-color: var(--sage-placeholder);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .photo-thumb-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-thumb-wrapper span {
            color: #5D6E62;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-kategori {
            background-color: #D8E4D6;
            color: #183A2A;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 6px 14px;
            border-radius: 20px;
        }

        .btn-hapus-card {
            background-color: #FFFFFF;
            border: 1px solid #DCDFE2;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.8rem;
            padding: 5px 14px;
            border-radius: 7px;
            transition: all 0.2s;
        }

        .btn-hapus-card:hover {
            background-color: #DC3545;
            border-color: #DC3545;
            color: #FFFFFF;
        }

        .btn-edit-card {
            background-color: #F4F5F3;
            border: 1px solid #DCDFE2;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 7px;
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .sidebar { width: 100%; }
            .main-content { padding: 24px 18px; }
        }
    </style>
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
                <li><a href="#">Dashboard</a></li>
                <li><a href="{{ route('admin.katalog.index') }}" class="active">Kelola Katalog</a></li>
                <li><a href="{{ route('admin.paket.index') }}">Kelola Paket</a></li>
                <li><a href="#">Kalender Jadwal</a></li>
                <li><a href="#">Kelola Pesanan</a></li>
                <li><a href="#">Kelola Membership</a></li>
                <li><a href="#">Laporan</a></li>
                <li><a href="#">Profil Akun</a></li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <a href="{{ route('katalog.index') }}">&larr; Kembali ke Website</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Kelola Katalog</h1>

            <button type="button" class="btn-primary-green" data-bs-toggle="modal" data-bs-target="#modalUnggahFoto">
                Unggah Foto Baru
            </button>
        </div>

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

        <div class="row g-4">
            @forelse($daftarFoto as $foto)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="admin-photo-card">
                        <div>
                            <div class="photo-thumb-wrapper" title="{{ $foto->Judul }}">
                                @if($foto->File_Foto)
                                    <img src="{{ asset('storage/' . $foto->File_Foto) }}" alt="{{ $foto->Judul }}">
                                @else
                                    <span>Foto</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between pt-1">
                            <span class="badge-kategori">
                                {{ $foto->kategori->Nama_Kategori ?? 'Umum' }}
                            </span>

                            <div class="d-flex gap-1">
                                <button type="button"
                                        class="btn-edit-card"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditFoto{{ $foto->ID_Katalog }}">
                                    Edit
                                </button>
                                <button type="button"
                                        class="btn-hapus-card"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapusFoto{{ $foto->ID_Katalog }}">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Edit Foto -->
                <div class="modal fade" id="modalEditFoto{{ $foto->ID_Katalog }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 border-0">
                            <form action="{{ route('admin.katalog.update', $foto->ID_Katalog) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Foto Katalog</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
                                        <input type="text" name="Judul" class="form-control" value="{{ $foto->Judul }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                        <select name="ID_Kategori" class="form-select" required>
                                            @foreach($daftarKategori as $kat)
                                                <option value="{{ $kat->ID_Kategori }}" {{ $foto->ID_Kategori == $kat->ID_Kategori ? 'selected' : '' }}>
                                                    {{ $kat->Nama_Kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Deskripsi</label>
                                        <textarea name="Deskripsi" class="form-control" rows="2">{{ $foto->Deskripsi }}</textarea>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-semibold">Ganti File Foto (Opsional)</label>
                                        <input type="file" name="File_Foto" class="form-control" accept=".jpg,.jpeg,.png">
                                        <small class="text-muted">Format: .jpg, .jpeg, .png (Maksimal 10 MB)</small>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-primary-green">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Dialog Konfirmasi Hapus -->
                <div class="modal fade" id="modalHapusFoto{{ $foto->ID_Katalog }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content rounded-4 border-0 text-center p-3">
                            <div class="modal-body">
                                <h6 class="fw-bold mb-2">Hapus Foto Katalog?</h6>
                                <p class="text-muted small mb-4">
                                    Foto <strong>"{{ $foto->Judul }}"</strong> akan dihapus secara permanen dari server dan database TBDB.
                                </p>
                                <form action="{{ route('admin.katalog.destroy', $foto->ID_Katalog) }}" method="POST" class="d-flex justify-content-center gap-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger px-3">Ya, Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    Belum ada foto di katalog. Klik tombol <strong>Unggah Foto Baru</strong> untuk menambahkan.
                </div>
            @endforelse
        </div>
    </main>
</div>

<!-- Modal Unggah Foto Baru -->
<div class="modal fade" id="modalUnggahFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <form action="{{ route('admin.katalog.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Unggah Foto Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" name="Judul" class="form-control" placeholder="Contoh: Akad Nikah Adat Jawa" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="ID_Kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($daftarKategori as $kat)
                                <option value="{{ $kat->ID_Kategori }}">{{ $kat->Nama_Kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="Deskripsi" class="form-control" rows="2" placeholder="Keterangan singkat sesi pemotretan"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Pilih Berkas Foto <span class="text-danger">*</span></label>
                        <input type="file" name="File_Foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted">Format gambar .jpg, .jpeg, atau .png dengan ukuran maksimal 10 MB.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-green">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>