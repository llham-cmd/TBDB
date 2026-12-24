@extends('customer.layouts.app')

@section('title', 'Pembayaran - Taman Indah Fotografi')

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
        margin-bottom: 18px;
        letter-spacing: -0.02em;
    }

    .payment-meta {
        border-top: 1px solid #EFEFEF;
        border-bottom: 1px solid #EFEFEF;
        padding: 12px 0;
        margin-bottom: 20px;
        font-size: 0.84rem;
    }

    .btn-bayar-submit {
        width: 100%;
        height: 46px;
        background-color: var(--btn-green);
        border: none;
        border-radius: 9px;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.92rem;
        transition: background-color 0.2s;
    }

    .btn-bayar-submit:hover {
        background-color: var(--btn-green-hover);
    }

    .btn-kembali {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 42px;
        margin-top: 10px;
        border: 1px solid #DCDFE2;
        border-radius: 9px;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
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

            <div class="payment-meta">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Kode Booking</span>
                    <span class="fw-bold">{{ $pesanan->Kode_Booking }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Paket</span>
                    <span class="fw-bold">{{ $pesanan->Nama_Paket }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">ID Transaksi</span>
                    <span class="fw-semibold">{{ $orderId }}</span>
                </div>
            </div>

            <div id="paymentFeedback" class="alert alert-warning py-2 small d-none mb-3"></div>

            <button type="button" id="btnPayMidtrans" class="btn-bayar-submit">
                Bayar Sekarang
            </button>
            <a href="{{ route('pemesanan.show', $pesanan->ID_Pemesanan) }}" class="btn-kembali">
                Kembali ke Rincian Pesanan
            </a>

            <p class="payment-footer-note">
                Pembayaran diproses aman oleh Midtrans (QRIS, Virtual Account, atau E-Wallet).
                Status berubah menjadi Lunas otomatis setelah pembayaran terverifikasi.
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    const payButton = document.getElementById('btnPayMidtrans');
    const feedback  = document.getElementById('paymentFeedback');
    const cekUrl    = "{{ route('pemesanan.bayar.cek', $pesanan->ID_Pemesanan) }}";

    function tampilkanPesan(teks, jenis = 'warning') {
        feedback.className = `alert alert-${jenis} py-2 small mb-3`;
        feedback.textContent = teks;
    }

    payButton.addEventListener('click', function () {
        if (typeof window.snap === 'undefined') {
            tampilkanPesan('Skrip Midtrans gagal dimuat. Periksa koneksi internet Anda.', 'danger');
            return;
        }

        window.snap.pay(@json($snapToken), {
            onSuccess: function () {
                window.location.href = cekUrl;
            },
            onPending: function () {
                window.location.href = cekUrl;
            },
            onError: function () {
                tampilkanPesan('Pembayaran gagal diproses. Silakan coba kembali.', 'danger');
            },
            onClose: function () {
                tampilkanPesan('Jendela pembayaran ditutup sebelum selesai. Klik Bayar Sekarang untuk melanjutkan.', 'warning');
            }
        });
    });
</script>
@endpush