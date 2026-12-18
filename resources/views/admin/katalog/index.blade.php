@extends('admin.layouts.app')

@section('title', 'Kelola Katalog - Admin Taman Indah Fotografi')

@push('styles')
<style>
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
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Kelola Katalog</h1>

        <button type="button" class="btn-primary-green" data-bs-toggle="modal" data-bs-target="#modalUnggahFoto">
            Unggah Foto Baru
        </button>
    </div>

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
@endsection