@extends('customer.layouts.app')

@section('title', 'Rekomendasi Paket - Taman Indah Fotography')

@push('styles')
<style>
    .hero-title {
        font-size: 2.05rem;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .hero-subtitle {
        font-size: 0.95rem;
        color: var(--text-muted);
        margin-bottom: 28px;
    }

    .criteria-card {
        background-color: #FFFFFF;
        border: 1px solid var(--border-soft);
        border-radius: 14px;
        padding: 24px;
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
    }

    .btn-cari-rekomendasi {
        width: 100%;
        height: 42px;
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 0.86rem;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-cari-rekomendasi:hover {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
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
    }

    .paket-cover {
        width: 100%;
        height: 190px;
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
        margin-bottom: 14px;
    }

    .paket-footer {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .paket-price {
        font-size: 0.96rem;
        font-weight: 800;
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

    .empty-dashed-box {
        border: 1.5px dashed #B5CBB8;
        background-color: #F7FAF7;
        border-radius: 12px;
        padding: 20px 22px;
        margin-top: 24px;
    }
</style>
@endpush

@section('content')
    <h1 class="hero-title">Rekomendasi Paket</h1>
    <p class="hero-subtitle">Temukan paket yang sesuai kebutuhan dan anggaran Anda.</p>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-lg-4">
            <div class="criteria-card">
                <h5 class="fw-bold mb-3">Kriteria</h5>

                <form action="{{ route('paket.rekomendasi') }}" method="GET">
                    <div class="mb-3">
                        <label class="filter-label" for="kategori">Jenis acara</label>
                        <select name="kategori" id="kategori" class="form-select filter-control">
                            <option value="semua">Semua kategori</option>
                            @foreach($daftarKategori as $kat)
                                <option value="{{ $kat->ID_Kategori }}" {{ (string) $kategoriFilter === (string) $kat->ID_Kategori ? 'selected' : '' }}>
                                    {{ $kat->Nama_Kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="filter-label" for="budget">Budget maksimal</label>
                        <input type="number"
                               name="budget"
                               id="budget"
                               value="{{ $budgetMax }}"
                               min="0"
                               class="form-control filter-control"
                               placeholder="Rp 3.000.000">
                    </div>

                    <div class="mb-4">
                        <label class="filter-label" for="durasi">Durasi</label>
                        <input type="text"
                               name="durasi"
                               id="durasi"
                               value="{{ $durasiFilter }}"
                               class="form-control filter-control"
                               placeholder="Contoh: 2 Jam / 1 Sesi">
                    </div>

                    <button type="submit" class="btn-cari-rekomendasi">Cari Rekomendasi</button>
                </form>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <h5 class="fw-bold mb-3">Paket yang direkomendasikan</h5>

            <div class="row g-4">
                @foreach($paketRekomendasi as $paket)
                    <div class="col-12 col-md-6">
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

                                <div class="paket-footer">
                                    <span class="paket-price">Rp {{ number_format($paket->Harga, 0, ',', '.') }}</span>
                                    <a href="{{ route('paket.show', $paket->ID_Paket) }}" class="btn-pesan">Pesan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($tidakAdaHasil)
                <div class="empty-dashed-box">
                    <div class="fw-bold text-dark mb-1">Tidak ditemukan paket yang sesuai dengan kriteria Anda</div>
                    <div class="text-muted small">Menampilkan rekomendasi paket terdekat yang tersedia untuk acara Anda.</div>
                </div>
            @endif
        </div>
    </div>
@endsection