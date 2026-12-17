@extends('customer.layouts.app')

@section('title', $paket->Nama_Paket . ' - Taman Indah Fotography')

@push('styles')
<style>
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
        .main-cover-box { height: 260px; }
    }
</style>
@endpush

@section('content')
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

                <a href="{{ route('pemesanan.create', $paket->ID_Paket) }}" class="btn-pesan-full d-block text-center text-decoration-none">
                    Pesan</a>
            </div>
        </div>
    </div>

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
@endsection