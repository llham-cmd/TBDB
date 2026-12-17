@extends('customer.layouts.app')

@section('title', 'Riwayat Pesanan - Taman Indah Fotography')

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

    .table-card {
        background-color: #FFFFFF;
        border: 1px solid #EBECE8;
        border-radius: 14px;
        padding: 24px 26px;
    }

    .search-input {
        height: 42px;
        max-width: 340px;
        border-radius: 9px;
        border: 1px solid #DCDFE2;
        font-size: 0.86rem;
        padding: 0 14px;
    }

    .search-input:focus {
        border-color: var(--btn-green);
        box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.1);
    }

    .riwayat-table th {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--text-muted);
        border-bottom: 1px solid #DCE5DC;
        padding: 10px 8px 12px 8px;
        white-space: nowrap;
    }

    .riwayat-table td {
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--text-dark);
        padding: 16px 8px;
        border-bottom: 1px solid #EFEFEF;
        vertical-align: middle;
    }

    .riwayat-table tr:last-child td {
        border-bottom: none;
    }

    .badge-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-lunas {
        background-color: #DCE9DD;
        color: #1F4E35;
    }

    .badge-menunggu {
        background-color: #F4F5F3;
        color: #3D4540;
        border: 1px solid #DCDFE2;
    }

    .badge-batal {
        background-color: #F8D7DA;
        color: #842029;
    }

    .btn-lihat {
        display: inline-block;
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-size: 0.8rem;
        font-weight: 700;
        padding: 7px 16px;
        border-radius: 8px;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .btn-lihat:hover {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    <h1 class="hero-title">Riwayat Pesanan</h1>
    <p class="hero-subtitle">Seluruh transaksi pemesanan Anda.</p>

    <div class="table-card">
        <form action="{{ route('riwayat.index') }}" method="GET" class="mb-4 d-flex gap-2">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   class="form-control search-input"
                   placeholder="Cari kode booking atau paket">
            <button type="submit" class="btn-lihat">Cari</button>
        </form>

        <div class="table-responsive">
            <table class="table table-borderless riwayat-table mb-0">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Paket</th>
                        <th>Pemotretan</th>
                        <th>Pembayaran</th>
                        <th>Pengerjaan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $item)
                        @php
                            $bayarClass = match($item->Status_Pembayaran) {
                                'Lunas' => 'badge-lunas',
                                'Kadaluarsa/Gagal' => 'badge-batal',
                                default => 'badge-menunggu',
                            };
                        @endphp
                        <tr>
                            <td class="fw-bold">{{ $item->Kode_Booking }}</td>
                            <td>{{ $item->Nama_Paket }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->Tanggal_Pemotretan)->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="badge-status {{ $bayarClass }}">
                                    {{ $item->Status_Pembayaran }}
                                </span>
                            </td>
                            <td>{{ $item->Status_Pengerjaan === 'Menunggu Konfirmasi' ? 'Belum dimulai' : $item->Status_Pengerjaan }}</td>
                            <td class="text-center">
                                <a href="{{ route('pemesanan.show', $item->ID_Pemesanan) }}" class="btn-lihat">
                                    Lihat Rincian
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada riwayat pesanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection