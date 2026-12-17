@extends('customer.layouts.app')

@section('title', 'Pembayaran - Taman Indah Fotography')

@push('styles')
<style>
    .payment-overlay {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        background-color: #3F4E44;
        border-radius: 16px;
    }

    .payment-card {
        width: 100%;
        max-width: 440px;
        background-color: #FFFFFF;
        border-radius: 14px;
        padding: 32px 30px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.22);
    }

    .payment-brand {
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 18px;
    }

    .payment-label-muted {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-bottom: 4px;
    }

    .payment-total {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 22px;
        letter-spacing: -0.02em;
    }

    .payment-section-title {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .method-option {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        border: 1px solid #DCDFE2;
        border-radius: 9px;
        padding: 13px 15px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: border-color 0.15s, background-color 0.15s;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
    }

    .method-option:hover {
        border-color: var(--btn-green);
        background-color: #F6F9F6;
    }

    .method-option input[type="radio"] {
        accent-color: #1D6DF2;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .btn-bayar-submit {
        width: 100%;
        height: 44px;
        margin-top: 12px;
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        border-radius: 9px;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .btn-bayar-submit:hover {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
    }

    .payment-footer-note {
        font-size: 0.74rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin-top: 14px;
        margin-bottom: 0;
    }
</style>
@endpush

@section('content')
    <div class="payment-overlay">
        <div class="payment-card">
            <div class="payment-brand">Taman Indah Fotografi</div>

            <div class="payment-label-muted">Total pembayaran</div>
            <div class="payment-total">Rp {{ number_format($pesanan->Total_Harga, 0, ',', '.') }}</div>

            <div class="payment-section-title">Pilih metode pembayaran</div>

            <form action="{{ route('pemesanan.bayar.proses', $pesanan->ID_Pemesanan) }}" method="POST">
                @csrf

                <label class="method-option">
                    <input type="radio" name="metode_pembayaran" value="QRIS" checked>
                    <span>QRIS</span>
                </label>

                <label class="method-option">
                    <input type="radio" name="metode_pembayaran" value="Virtual Account">
                    <span>Virtual Account</span>
                </label>

                <label class="method-option">
                    <input type="radio" name="metode_pembayaran" value="E-Wallet">
                    <span>E-Wallet</span>
                </label>

                <button type="submit" class="btn-bayar-submit">Bayar</button>
            </form>

            <p class="payment-footer-note">
                Status berubah menjadi Lunas otomatis setelah pembayaran terverifikasi.
            </p>
        </div>
    </div>
@endsection