@extends('admin.layouts.app')

@section('title', 'Kelola Pesanan - Admin Taman Indah Fotografi')

@push('styles')
<style>
    .search-input-pesanan {
        max-width: 280px;
        height: 42px;
        border: 1px solid #C8D1C6;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 0.88rem;
        color: var(--text-dark);
    }

    .search-input-pesanan:focus {
        outline: none;
        border-color: var(--btn-green);
        box-shadow: 0 0 0 3px rgba(43, 91, 63, 0.1);
    }

    .pesanan-table thead th {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-dark);
        border-bottom: 1px solid #C8D1C6;
        padding: 12px 10px;
        white-space: nowrap;
    }

    .pesanan-table tbody tr {
        cursor: pointer;
        transition: background-color 0.15s;
    }

    .pesanan-table tbody tr:hover {
        background-color: #F4F7F3;
    }

    .pesanan-table tbody tr.selected-row {
        background-color: #EAF2E8;
    }

    .pesanan-table tbody td {
        font-size: 0.88rem;
        font-weight: 500;
        color: var(--text-dark);
        padding: 14px 10px;
        border-bottom: 1px solid #E5EAE3;
        vertical-align: middle;
    }

    .pesanan-table tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-pembayaran {
        display: inline-block;
        background-color: #DCE9DD;
        color: #183A2A;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .detail-panel {
        background-color: #FFFFFF;
        border: 1px solid #C8D1C6;
        border-radius: 14px;
        padding: 24px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #E5EAE3;
        font-size: 0.88rem;
    }

    .detail-row .label {
        color: #4A544E;
        font-weight: 500;
    }

    .detail-row .value {
        color: var(--text-dark);
        font-weight: 700;
        text-align: right;
    }

    .status-option {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1px solid #C8D1C6;
        border-radius: 10px;
        padding: 11px 14px;
        margin-bottom: 10px;
        cursor: pointer;
        font-size: 0.88rem;
        font-weight: 500;
        color: var(--text-dark);
        transition: border-color 0.15s, background-color 0.15s;
    }

    .status-option:hover {
        background-color: #F6F8F5;
    }

    .status-option input[type="radio"] {
        accent-color: #1D6DF2;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .btn-panel-outline {
        width: 100%;
        background-color: #FFFFFF;
        border: 1px solid #C8D1C6;
        color: var(--text-dark);
        font-weight: 700;
        font-size: 0.88rem;
        padding: 10px 16px;
        border-radius: 10px;
        transition: all 0.2s;
    }

    .btn-panel-outline:hover {
        background-color: #F2F4F2;
    }

    .btn-panel-outline.btn-batal:hover {
        background-color: #DC3545;
        border-color: #DC3545;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    <div class="page-header mb-4">
        <h1>Kelola Pesanan</h1>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Kolom Kiri: Pencarian & Tabel Pesanan -->
        <div class="col-12 col-xl-8">
            <div class="card-panel" style="border-color: #C8D1C6;">
                <form action="{{ route('admin.pesanan.index') }}" method="GET" class="mb-3">
                    <input type="text"
                           name="search"
                           value="{{ $search ?? '' }}"
                           class="form-control search-input-pesanan"
                           placeholder="Cari data pemesanan">
                </form>

                <div class="table-responsive">
                    <table class="table pesanan-table mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Customer</th>
                                <th>Paket</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarPesanan as $index => $pesanan)
                                <tr class="{{ $index === 0 ? 'selected-row' : '' }}"
                                    data-id="{{ $pesanan->ID_Pemesanan }}"
                                    data-kode="{{ $pesanan->Kode_Booking }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($pesanan->Tanggal_Pemotretan)->translatedFormat('d M Y') }}"
                                    data-pembayaran="{{ $pesanan->Status_Pembayaran }}"
                                    data-pengerjaan="{{ $pesanan->Status_Pengerjaan ?? 'Sesi Pemotretan' }}"
                                    onclick="pilihPesanan(this)">
                                    <td class="fw-semibold">{{ $pesanan->Kode_Booking }}</td>
                                    <td>{{ $pesanan->Nama_Customer }}</td>
                                    <td>{{ $pesanan->Nama_Paket }}</td>
                                    <td>
                                        <span class="badge-pembayaran">{{ $pesanan->Status_Pembayaran }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        Belum ada data pemesanan masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Panel Detail Pesanan -->
        <div class="col-12 col-xl-4">
            @php
                $first = $daftarPesanan->first();
            @endphp

            <div class="detail-panel">
                <h5 class="fw-bold mb-3" style="font-size: 1.08rem;">Detail Pesanan</h5>

                <div class="detail-row">
                    <span class="label">Kode booking</span>
                    <span class="value" id="detailKode">{{ $first->Kode_Booking ?? '-' }}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tanggal pemotretan</span>
                    <span class="value" id="detailTanggal">
                        {{ $first ? \Carbon\Carbon::parse($first->Tanggal_Pemotretan)->translatedFormat('d M Y') : '-' }}
                    </span>
                </div>
                <div class="detail-row mb-3">
                    <span class="label">Pembayaran</span>
                    <span class="value" id="detailPembayaran">{{ $first->Status_Pembayaran ?? '-' }}</span>
                </div>

                <form id="formUpdateStatus"
                      action="{{ $first ? route('admin.pesanan.updateStatus', $first->ID_Pemesanan) : '#' }}"
                      method="POST">
                    @csrf
                    @method('PUT')

                    <div class="fw-bold small mb-2" style="color: var(--text-dark);">Status pengerjaan</div>

                    @foreach(['Sesi Pemotretan', 'Proses Editing', 'Selesai'] as $opsi)
                        <label class="status-option">
                            <input type="radio"
                                   name="Status_Pengerjaan"
                                   value="{{ $opsi }}"
                                   {{ ($first->Status_Pengerjaan ?? 'Proses Editing') === $opsi ? 'checked' : '' }}
                                   {{ !$first ? 'disabled' : '' }}>
                            <span>{{ $opsi }}</span>
                        </label>
                    @endforeach

                    <button type="submit"
                            class="btn-panel-outline mt-2 mb-2"
                            {{ !$first ? 'disabled' : '' }}>
                        Update Status
                    </button>
                </form>

                <form id="formBatalkan"
                      action="{{ $first ? route('admin.pesanan.batalkan', $first->ID_Pemesanan) : '#' }}"
                      method="POST"
                      onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="btn-panel-outline btn-batal"
                            {{ !$first ? 'disabled' : '' }}>
                        Batalkan Pesanan
                    </button>
                </form>

                <div class="text-muted mt-2" style="font-size: 0.74rem;">
                    Pembatalan mengembalikan kuota tanggal.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const updateUrlTpl   = "{{ route('admin.pesanan.updateStatus', ['id' => 999999]) }}";
    const batalkanUrlTpl = "{{ route('admin.pesanan.batalkan', ['id' => 999999]) }}";

    function pilihPesanan(row) {
        document.querySelectorAll('.pesanan-table tbody tr').forEach(tr => tr.classList.remove('selected-row'));
        row.classList.add('selected-row');

        const d = row.dataset;
        document.getElementById('detailKode').textContent = d.kode;
        document.getElementById('detailTanggal').textContent = d.tanggal;
        document.getElementById('detailPembayaran').textContent = d.pembayaran;

        document.getElementById('formUpdateStatus').action = updateUrlTpl.replace('999999', d.id);
        document.getElementById('formBatalkan').action = batalkanUrlTpl.replace('999999', d.id);

        document.querySelectorAll('input[name="Status_Pengerjaan"]').forEach(radio => {
            radio.checked = (radio.value === d.pengerjaan);
        });
    }
</script>
@endpush