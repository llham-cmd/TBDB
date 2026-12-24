@extends('customer.layouts.app')

@section('title', 'Rincian Pesanan - Taman Indah Fotography')

@push('styles')
    <style>
        .rincian-title {
            font-size: 2.05rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 4px;
            letter-spacing: -0.02em;
        }

        .kode-booking-text {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 28px;
        }

        /* Progress Bar 6 Tahap */
        .order-stepper {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 6px;
            margin-bottom: 32px;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .step-bar {
            height: 6px;
            border-radius: 999px;
            background-color: #DFDDD6;
            transition: background-color 0.25s;
        }

        .step-item.active .step-bar {
            background-color: var(--btn-green);
        }

        .step-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-muted);
            line-height: 1.3;
        }

        .step-item.active .step-label {
            color: var(--text-dark);
        }

        /* Card Detail & Ringkasan */
        .info-card {
            background-color: #FFFFFF;
            border: 1px solid #EBECE8;
            border-radius: 14px;
            padding: 26px 28px;
            height: 100%;
        }

        .info-card-title {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 18px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 0;
            border-bottom: 1px solid #EFEFEF;
            font-size: 0.88rem;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--text-muted);
            font-weight: 500;
        }

        .detail-value {
            color: var(--text-dark);
            font-weight: 700;
            text-align: right;
        }

        .badge-status-bayar {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .badge-menunggu {
            background-color: #DCE9DD;
            color: #1F4E35;
        }

        .badge-lunas {
            background-color: var(--btn-green);
            color: #FFFFFF;
        }

        .badge-gagal {
            background-color: #F8D7DA;
            color: #842029;
        }

        .total-row {
            border-top: 1px solid #DFDFDF;
            border-bottom: none;
            padding-top: 14px;
            margin-top: 4px;
        }

        .btn-bayar-sekarang {
            width: 100%;
            height: 44px;
            background-color: var(--btn-green);
            border: none;
            border-radius: 9px;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 0.88rem;
            margin-top: 16px;
            transition: background-color 0.2s;
        }

        .btn-bayar-sekarang:hover {
            background-color: var(--btn-green-hover);
        }

        .btn-bayar-sekarang:disabled {
            background-color: #9DB5A6;
            cursor: not-allowed;
        }

        .payment-note {
            font-size: 0.74rem;
            color: var(--text-muted);
            text-align: center;
            margin-top: 8px;
            margin-bottom: 14px;
        }

        .btn-invoice {
            width: 100%;
            height: 42px;
            background-color: #FFFFFF;
            border: 1px solid #DCDFE2;
            border-radius: 9px;
            color: var(--text-dark);
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-invoice:hover:not(.disabled) {
            background-color: #F4F5F3;
            color: var(--text-dark);
        }

        .btn-invoice.disabled {
            opacity: 0.55;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .order-stepper {
                grid-template-columns: repeat(3, 1fr);
                gap: 12px 6px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $statusBayar = $pesanan->Status_Pembayaran;
        $statusKerja = $pesanan->Status_Pengerjaan;

        // Tentukan tahap aktif progress bar (1 sampai 6)
        $currentStep = 2; // Default: Pesanan dibuat & Menunggu pembayaran
        if ($statusBayar === 'Lunas') {
            $currentStep = 3;
        }
        if ($statusKerja === 'Sesi Pemotretan') {
            $currentStep = 4;
        } elseif ($statusKerja === 'Proses Editing') {
            $currentStep = 5;
        } elseif ($statusKerja === 'Selesai') {
            $currentStep = 6;
        }

        $badgeClass = match ($statusBayar) {
            'Lunas' => 'badge-lunas',
            'Kadaluarsa/Gagal' => 'badge-gagal',
            default => 'badge-menunggu',
        };
    @endphp

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger rounded-3 mb-4">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="rincian-title">Rincian Pesanan</h1>
    <p class="kode-booking-text">Kode Booking: <strong>{{ $pesanan->Kode_Booking }}</strong></p>

    <!-- Progress Bar 6 Tahap -->
    <div class="order-stepper">
        <div class="step-item {{ $currentStep >= 1 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Pesanan dibuat</div>
        </div>
        <div class="step-item {{ $currentStep >= 2 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Menunggu<br>pembayaran</div>
        </div>
        <div class="step-item {{ $currentStep >= 3 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Lunas</div>
        </div>
        <div class="step-item {{ $currentStep >= 4 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Sesi pemotretan</div>
        </div>
        <div class="step-item {{ $currentStep >= 5 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Editing</div>
        </div>
        <div class="step-item {{ $currentStep >= 6 ? 'active' : '' }}">
            <div class="step-bar"></div>
            <div class="step-label">Selesai</div>
        </div>
    </div>

    <div class="row g-4 align-items-stretch">
        <!-- Kolom Kiri: Detail Pemesanan -->
        <div class="col-12 col-lg-7">
            <div class="info-card">
                <h2 class="info-card-title">Detail Pemesanan</h2>

                <div class="detail-row">
                    <span class="detail-label">Paket</span>
                    <span class="detail-value">{{ $pesanan->Nama_Paket }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Tanggal pemotretan</span>
                    <span class="detail-value">
                        {{ \Carbon\Carbon::parse($pesanan->Tanggal_Pemotretan)->translatedFormat('d F Y') }}
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Jam</span>
                    <span class="detail-value">
                        {{ \Carbon\Carbon::parse($pesanan->Jam_Pemotretan)->format('H:i') }} WIB
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Lokasi</span>
                    <span class="detail-value">{{ $pesanan->Lokasi }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status pembayaran</span>
                    <span class="detail-value">
                        <span class="badge-status-bayar {{ $badgeClass }}">
                            {{ $statusBayar }}
                        </span>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Status pengerjaan</span>
                    <span class="detail-value">
                        {{ $statusKerja === 'Menunggu Konfirmasi' ? 'Belum dimulai' : $statusKerja }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Biaya -->
        <div class="col-12 col-lg-5">
            <div class="info-card">
                <h2 class="info-card-title">Ringkasan Biaya</h2>

                <div class="detail-row">
                    <span class="detail-label">Harga paket</span>
                    <span class="detail-value">Rp {{ number_format($pesanan->Harga_Paket, 0, ',', '.') }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Diskon voucher</span>
                    <span class="detail-value">- Rp {{ number_format($diskon, 0, ',', '.') }}</span>
                </div>

                <div class="detail-row total-row">
                    <span class="detail-label fw-bold text-dark">Total</span>
                    <span class="detail-value fs-6">Rp {{ number_format($pesanan->Total_Harga, 0, ',', '.') }}</span>
                </div>

                @if($statusBayar === 'Lunas')
                    <button type="button" class="btn-bayar-sekarang" disabled>
                        Pembayaran Lunas
                    </button>
                @else
                    <a href="{{ route('pemesanan.bayar', $pesanan->ID_Pemesanan) }}"
                        class="btn-bayar-sekarang d-flex align-items-center justify-content-center text-decoration-none">
                        Bayar Sekarang
                    </a>
                @endif
                <div class="payment-note">QRIS, Virtual Account, atau E-Wallet via Midtrans.</div>

                <a href="{{ route('pemesanan.invoice', $pesanan->ID_Pemesanan) }}" class="btn-invoice {{ $statusBayar !== 'Lunas' ? 'disabled' : '' }}">
                    Cetak / Download Invoice
                </a>
                <div class="payment-note mb-0">
                    {{ $statusBayar === 'Lunas' ? 'Invoice siap diunduh.' : 'Invoice tersedia setelah status Lunas.' }}
                </div>
            </div>
        </div>
    </div>
@endsection