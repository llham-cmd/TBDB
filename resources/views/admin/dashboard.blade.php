@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - Taman Indah Fotografi')

@push('styles')
<style>
    .stat-card {
        background-color: #FFFFFF;
        border: 1px solid var(--border-soft);
        border-radius: 14px;
        padding: 20px 24px;
        height: 100%;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 500;
        color: #5C6560;
        margin-bottom: 6px;
    }

    .stat-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0;
    }

    .chart-placeholder {
        background-color: #D8E4D6;
        border-radius: 12px;
        min-height: 135px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2B3A30;
        font-size: 0.88rem;
        font-weight: 500;
        padding: 16px;
    }

    .btn-outline-cetak {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.88rem;
        padding: 9px 20px;
        border-radius: 8px;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .btn-outline-cetak:hover {
        background-color: #F2F4F2;
    }

    .pesanan-table thead th {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-dark);
        border-bottom: 1px solid #DCDFE2;
        padding: 10px 8px 12px 8px;
        white-space: nowrap;
    }

    .pesanan-table tbody td {
        font-size: 0.86rem;
        font-weight: 500;
        color: var(--text-dark);
        padding: 14px 8px;
        border-bottom: 1px solid #F0F2EF;
        vertical-align: middle;
    }

    .pesanan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-bayar-menunggu,
    .badge-bayar-lunas {
        display: inline-block;
        background-color: #DCE9DD;
        color: #183A2A;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .btn-update-status {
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

    .btn-update-status:hover {
        background-color: var(--btn-green);
        border-color: var(--btn-green);
        color: #FFFFFF;
    }

    @media print {
        .sidebar, .no-print { display: none !important; }
        .main-content { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
    <div class="page-header mb-4">
        <h1>Dashboard Admin</h1>
    </div>

    <!-- 3 Kartu Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total pesanan</div>
                <div class="stat-value">{{ number_format($totalPesanan ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total pendapatan</div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card">
                <div class="stat-label">Menunggu pembayaran</div>
                <div class="stat-value">{{ number_format($menungguPembayaran ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Filter Tanggal & Grafik -->
    <div class="card-panel mb-4">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-3 align-items-end mb-3 no-print">
            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small mb-1" for="tanggal_mulai">Tanggal mulai</label>
                <input type="date"
                       id="tanggal_mulai"
                       name="tanggal_mulai"
                       value="{{ $tanggalMulai ?? '' }}"
                       class="form-control"
                       style="height: 40px; border-radius: 8px; border-color: #DCDFE2;">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label fw-bold small mb-1" for="tanggal_selesai">Tanggal selesai</label>
                <input type="date"
                       id="tanggal_selesai"
                       name="tanggal_selesai"
                       value="{{ $tanggalSelesai ?? '' }}"
                       class="form-control"
                       style="height: 40px; border-radius: 8px; border-color: #DCDFE2;">
            </div>
            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn-primary-green flex-fill">Tampilkan</button>
                <button type="button" onclick="window.print()" class="btn-outline-cetak flex-fill">Cetak PDF / Excel</button>
            </div>
        </form>

        <div class="chart-placeholder">
            Grafik total transaksi dan pendapatan
        </div>
    </div>

    <!-- Tabel Pesanan Masuk -->
    <div class="card-panel">
        <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Pesanan Masuk</h5>

        <div class="table-responsive">
            <table class="table pesanan-table mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Paket</th>
                        <th>Pemotretan</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananMasuk as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->Kode_Booking }}</td>
                            <td>{{ $item->Nama_Customer ?? '-' }}</td>
                            <td>{{ $item->Nama_Paket ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->Tanggal_Pemotretan)->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="{{ $item->Status_Pembayaran === 'Lunas' ? 'badge-bayar-lunas' : 'badge-bayar-menunggu' }}">
                                    {{ $item->Status_Pembayaran }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ Route::has('admin.pesanan.index') ? route('admin.pesanan.index') : '#' }}" class="btn-update-status">
                                    Update Status
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection