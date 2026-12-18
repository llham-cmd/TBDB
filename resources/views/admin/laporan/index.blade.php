@extends('admin.layouts.app')

@section('title', 'Laporan Transaksi - Admin Taman Indah Fotografi')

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

    .btn-outline-cetak {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.88rem;
        padding: 9px 18px;
        border-radius: 8px;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .btn-outline-cetak:hover {
        background-color: #F2F4F2;
    }

    .bar-chart-container {
        display: flex;
        align-items: flex-end;
        gap: 16px;
        height: 170px;
        padding-top: 20px;
        overflow-x: auto;
    }

    .bar-item {
        flex: 1;
        min-width: 72px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 100%;
    }

    .bar-fill {
        width: 100%;
        background-color: #2B5B3F;
        border-radius: 8px 8px 0 0;
        min-height: 24px;
        transition: height 0.3s ease;
    }

    .bar-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #4A544E;
        margin-top: 8px;
        white-space: nowrap;
    }

    .laporan-table thead th {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-dark);
        border-bottom: 1px solid #DCDFE2;
        padding: 12px 10px;
        white-space: nowrap;
    }

    .laporan-table tbody td {
        font-size: 0.88rem;
        font-weight: 500;
        color: var(--text-dark);
        padding: 14px 10px;
        border-bottom: 1px solid #F0F2EF;
        vertical-align: middle;
    }

    .laporan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-lunas {
        display: inline-block;
        background-color: #DCE9DD;
        color: #183A2A;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
    }

    @media print {
        .sidebar, .no-print { display: none !important; }
        .main-content { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
    <div class="page-header mb-4">
        <h1>Laporan Transaksi</h1>
        <button type="button" onclick="window.print()" class="btn-outline-cetak no-print">
            Cetak PDF / Excel
        </button>
    </div>

    <!-- Filter Tanggal -->
    <div class="card-panel mb-4 no-print">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label class="form-label fw-bold small mb-1" for="tanggal_mulai">Tanggal mulai</label>
                <input type="date"
                       id="tanggal_mulai"
                       name="tanggal_mulai"
                       value="{{ $tanggalMulai ?? '' }}"
                       class="form-control"
                       style="height: 42px; border-radius: 8px; border-color: #DCDFE2;">
            </div>
            <div class="col-12 col-md-5">
                <label class="form-label fw-bold small mb-1" for="tanggal_selesai">Tanggal selesai</label>
                <input type="date"
                       id="tanggal_selesai"
                       name="tanggal_selesai"
                       value="{{ $tanggalSelesai ?? '' }}"
                       class="form-control"
                       style="height: 42px; border-radius: 8px; border-color: #DCDFE2;">
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn-primary-green" style="height: 42px;">Tampilkan</button>
            </div>
        </form>
    </div>

    <!-- 2 Kartu Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6">
            <div class="stat-card">
                <div class="stat-label">Total pesanan</div>
                <div class="stat-value">{{ number_format($totalPesanan, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="stat-card">
                <div class="stat-label">Total pendapatan</div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Grafik Transaksi dan Pendapatan -->
    <div class="card-panel mb-4">
        <h5 class="fw-bold mb-1" style="font-size: 1.05rem;">Grafik Transaksi dan Pendapatan</h5>
        <div class="text-muted small mb-2">
            {{ $rekapBulan->isEmpty() ? 'Ilustrasi, data belum terisi' : 'Rekap pendapatan berdasarkan transaksi Lunas' }}
        </div>

        <div class="bar-chart-container">
            @forelse($rekapBulan as $bulan => $nominal)
                @php
                    $tinggi = max(18, round(($nominal / $maxPendapatan) * 100));
                @endphp
                <div class="bar-item" title="Rp {{ number_format($nominal, 0, ',', '.') }}">
                    <div class="bar-fill" style="height: {{ $tinggi }}%;"></div>
                    <div class="bar-label">{{ $bulan }}</div>
                </div>
            @empty
                @foreach([40, 65, 45, 85, 55, 95, 75] as $persen)
                    <div class="bar-item">
                        <div class="bar-fill" style="height: {{ $persen }}%;"></div>
                        <div class="bar-label">[Bln]</div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi Lunas -->
    <div class="card-panel">
        <div class="table-responsive">
            <table class="table laporan-table mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Customer</th>
                        <th>Paket</th>
                        <th>Pemotretan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->Kode_Booking }}</td>
                            <td>{{ $item->Nama_Customer }}</td>
                            <td>{{ $item->Nama_Paket }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->Tanggal_Pemotretan)->translatedFormat('d M Y') }}</td>
                            <td class="fw-semibold">Rp {{ number_format($item->Total_Harga, 0, ',', '.') }}</td>
                            <td><span class="badge-lunas">{{ $item->Status_Pembayaran }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada transaksi lunas pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection