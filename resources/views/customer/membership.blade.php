@extends('customer.layouts.app')

@section('title', 'Membership - Taman Indah Fotography')

@push('styles')
<style>
    .hero-title {
        font-size: 2.05rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 4px;
        letter-spacing: -0.02em;
    }

    .hero-subtitle {
        font-size: 0.92rem;
        color: var(--text-muted);
        margin-bottom: 24px;
    }

    .status-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 22px 26px;
        margin-bottom: 24px;
    }

    .level-pill {
        display: inline-block;
        background-color: #DCE9DD;
        color: var(--primary-dark);
        font-size: 0.78rem;
        font-weight: 700;
        padding: 5px 14px;
        border-radius: 999px;
    }

    .progress-track {
        width: 100%;
        height: 10px;
        background-color: #DCE9DD;
        border-radius: 999px;
        overflow: hidden;
        margin: 16px 0 10px 0;
    }

    .progress-fill {
        height: 100%;
        background-color: var(--btn-green);
        border-radius: 999px;
        transition: width 0.3s ease;
    }

    .tier-mini-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 22px 24px;
        height: 100%;
    }

    .tier-mini-card.active {
        border: 2px solid var(--btn-green);
    }

    .tier-mini-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 6px;
    }

    .tier-mini-text {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 2px;
    }

    .voucher-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 24px 26px;
    }

    .voucher-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 16px;
    }

    .voucher-table th {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-muted);
        border-bottom: 1px solid #DCE5DC;
        padding-bottom: 12px;
    }

    .voucher-table td {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        padding: 18px 8px;
        border-bottom: 1px solid #EFEFEF;
        vertical-align: middle;
    }

    .voucher-table tr:last-child td {
        border-bottom: none;
    }

    .btn-klaim {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-size: 0.82rem;
        font-weight: 700;
        padding: 7px 24px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-klaim:hover:not(:disabled) {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
    }

    .btn-klaim:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
    @php
        $targetSilver = 500;
        $targetGold   = 1500;
        $nextLevel    = $level === 'Bronze' ? 'Silver' : ($level === 'Silver' ? 'Gold' : 'Gold');
        $nextTarget   = $level === 'Bronze' ? $targetSilver : $targetGold;
        $sisaPoin     = max(0, $nextTarget - $poin);
        $persen       = min(100, $nextTarget > 0 ? round(($poin / $nextTarget) * 100) : 0);
    @endphp

    @if(session('success'))
        <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
    @endif

    <h1 class="hero-title">Membership</h1>
    <p class="hero-subtitle">Level keanggotaan, poin, dan voucher diskon Anda.</p>

    <!-- Card Status & Progress Bar -->
    <div class="status-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="level-pill">Level saat ini: {{ $level }}</span>
            <div class="small fw-semibold text-dark">
                Poin: <strong>{{ number_format($poin, 0, ',', '.') }}</strong>
                <span class="mx-2 text-muted">|</span>
                Total transaksi: <strong>Rp {{ number_format($totalTrx, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="progress-track">
            <div class="progress-fill" style="width: {{ max(10, $persen) }}%;"></div>
        </div>

        <div class="small text-muted fw-semibold">
            @if($level === 'Gold')
                Anda telah mencapai level tertinggi (Gold)!
            @else
                {{ number_format($sisaPoin, 0, ',', '.') }} poin lagi menuju {{ $nextLevel }}
            @endif
        </div>
    </div>

    <!-- 3 Card Level -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="tier-mini-card {{ $level === 'Bronze' ? 'active' : '' }}">
                <div class="tier-mini-title">Bronze</div>
                <div class="tier-mini-text">0 poin</div>
                <div class="tier-mini-text">Akumulasi poin & voucher reguler</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tier-mini-card {{ $level === 'Silver' ? 'active' : '' }}">
                <div class="tier-mini-title">Silver</div>
                <div class="tier-mini-text">500 poin</div>
                <div class="tier-mini-text">Diskon paket & prioritas jadwal</div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tier-mini-card {{ $level === 'Gold' ? 'active' : '' }}">
                <div class="tier-mini-title">Gold</div>
                <div class="tier-mini-text">1.500 poin</div>
                <div class="tier-mini-text">Voucher besar & prioritas editing</div>
            </div>
        </div>
    </div>

    <!-- Card Voucher Diskon -->
    <div class="voucher-card">
        <h2 class="voucher-title">Voucher Diskon</h2>

        <div class="table-responsive">
            <table class="table table-borderless voucher-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 48%;">Voucher</th>
                        <th style="width: 28%;">Poin dibutuhkan</th>
                        <th style="width: 24%;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vouchers as $voucher)
                        @php
                            $cukup = $poin >= $voucher->Poin_Dibutuhkan;
                        @endphp
                        <tr>
                            <td>{{ $voucher->Nama_Voucher }}</td>
                            <td>{{ number_format($voucher->Poin_Dibutuhkan, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <form action="{{ route('membership.klaim', $voucher->ID_Voucher) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-klaim" {{ !$cukup ? 'disabled' : '' }}>
                                        Klaim
                                    </button>
                                </form>
                                @if(!$cukup)
                                    <div class="text-danger mt-1" style="font-size: 0.72rem; font-weight: 600;">
                                        Poin tidak cukup
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td>Diskon 50.000</td>
                            <td>100</td>
                            <td class="text-center">
                                <button type="button" class="btn-klaim" disabled>Klaim</button>
                            </td>
                        </tr>
                        <tr>
                            <td>Diskon 150.000</td>
                            <td>300</td>
                            <td class="text-center">
                                <button type="button" class="btn-klaim" disabled>Klaim</button>
                                <div class="text-danger mt-1" style="font-size: 0.72rem; font-weight: 600;">
                                    Poin tidak cukup
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection