@extends('customer.layouts.app')

@section('title', 'Daftar Jadi Member - Taman Indah Fotography')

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
        margin-bottom: 26px;
    }

    .tier-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 22px 24px;
        height: 100%;
    }

    .tier-card.active {
        border: 2px solid var(--btn-green);
    }

    .tier-badge {
        display: inline-block;
        background-color: #DCE9DD;
        color: var(--primary-dark);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .tier-name {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .tier-req {
        font-size: 0.78rem;
        color: var(--text-muted);
        margin-bottom: 16px;
    }

    .tier-benefits {
        list-style: none;
        padding-left: 14px;
        margin: 0;
        font-size: 0.8rem;
        color: var(--text-dark);
        font-weight: 600;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .panel-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 26px 28px;
        height: 100%;
    }

    .panel-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 4px;
    }

    .panel-subtitle {
        font-size: 0.8rem;
        color: var(--text-muted);
        margin-bottom: 18px;
    }

    .form-label-custom {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 6px;
        display: block;
    }

    .form-control-custom {
        height: 42px;
        border-radius: 9px;
        border: 1px solid #DCDFE2;
        font-size: 0.86rem;
        color: var(--text-dark);
        padding: 0 14px;
    }

    .form-control-custom:focus {
        border-color: var(--btn-green);
        box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.1);
    }

    .btn-daftar-member {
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

    .btn-daftar-member:hover {
        background-color: var(--btn-green-hover);
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 0;
        border-bottom: 1px solid #EFEFEF;
        font-size: 0.84rem;
    }

    .summary-label {
        color: var(--text-muted);
        font-weight: 500;
    }

    .summary-value {
        color: var(--text-dark);
        font-weight: 700;
    }

    .summary-note {
        font-size: 0.75rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin-top: 14px;
        margin-bottom: 0;
    }
</style>
@endpush

@section('content')
    <h1 class="hero-title">Daftar Jadi Member</h1>
    <p class="hero-subtitle">Pilih level keanggotaan dan nikmati poin serta voucher diskon di setiap pemesanan.</p>

    <!-- 3 Card Level Membership -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="tier-card active">
                <span class="tier-badge">Level awal</span>
                <div class="tier-name">Bronze</div>
                <div class="tier-req">Syarat: 0 poin (Gratis saat daftar)</div>
                <ul class="tier-benefits">
                    <li>Akumulasi poin setiap transaksi</li>
                    <li>Voucher selamat datang</li>
                    <li>Akses promo member reguler</li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tier-card">
                <span class="tier-badge">Level 2</span>
                <div class="tier-name">Silver</div>
                <div class="tier-req">Syarat: 500 poin</div>
                <ul class="tier-benefits">
                    <li>Diskon khusus paket pilihan</li>
                    <li>Prioritas jadwal pemotretan</li>
                    <li>Bonus poin ulang tahun</li>
                </ul>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="tier-card">
                <span class="tier-badge">Level 3</span>
                <div class="tier-name">Gold</div>
                <div class="tier-req">Syarat: 1.500 poin</div>
                <ul class="tier-benefits">
                    <li>Voucher diskon nominal lebih besar</li>
                    <li>Prioritas proses editing foto</li>
                    <li>Bonus item cetak eksklusif</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4 align-items-stretch">
        <!-- Kolom Kiri: Data Member -->
        <div class="col-12 col-lg-8">
            <div class="panel-card">
                <h2 class="panel-title">Data Member</h2>
                <p class="panel-subtitle">Data diambil dari akun Anda, lengkapi jika diperlukan.</p>

                <form action="{{ route('membership.daftar.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label-custom" for="nama">Nama lengkap</label>
                        <input type="text"
                               name="nama"
                               id="nama"
                               class="form-control form-control-custom @error('nama') is-invalid @enderror"
                               placeholder="Nama lengkap"
                               value="{{ old('nama', $user->Nama ?? '') }}"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label-custom" for="email">Email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control form-control-custom @error('email') is-invalid @enderror"
                                   placeholder="nama@email.com"
                                   value="{{ old('email', $user->Email ?? '') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label-custom" for="no_hp">Nomor WhatsApp</label>
                            <input type="text"
                                   name="no_hp"
                                   id="no_hp"
                                   class="form-control form-control-custom @error('no_hp') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx"
                                   value="{{ old('no_hp', $user->No_HP ?? '') }}"
                                   required>
                            <div class="text-muted mt-1" style="font-size: 0.72rem;">10 sampai 15 digit</div>
                            @error('no_hp')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="setuju" id="setuju" required>
                        <label class="form-check-label small fw-semibold text-dark" for="setuju">
                            Saya menyetujui syarat dan ketentuan keanggotaan.
                        </label>
                        @error('setuju')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-daftar-member">Daftar Member</button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Member -->
        <div class="col-12 col-lg-4">
            <div class="panel-card">
                <h2 class="panel-title mb-3">Ringkasan Member</h2>

                <div class="summary-row">
                    <span class="summary-label">Level awal</span>
                    <span class="badge rounded-pill px-3 py-1" style="background:#DCE9DD;color:#183A2A;font-size:0.75rem;">Bronze</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Poin awal</span>
                    <span class="summary-value">0</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Voucher selamat datang</span>
                    <span class="summary-value">WELCOME10</span>
                </div>

                <div class="summary-row border-bottom-0">
                    <span class="summary-label">Syarat naik ke Silver</span>
                    <span class="summary-value">500 poin</span>
                </div>

                <p class="summary-note">
                    Level naik otomatis sesuai akumulasi poin dan total transaksi Anda.
                </p>
            </div>
        </div>
    </div>
@endsection