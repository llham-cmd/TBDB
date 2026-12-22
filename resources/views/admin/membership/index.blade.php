@extends('admin.layouts.app')

@section('title', 'Kelola Membership - Admin Taman Indah Fotografi')

@push('styles')
<style>
    .stat-card {
        background-color: #FFFFFF;
        border: 1px solid var(--border-soft);
        border-radius: 14px;
        padding: 18px 22px;
        height: 100%;
    }

    .stat-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: #5C6560;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 1.55rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0;
    }

    .table-clean thead th {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-dark);
        border-bottom: 1px solid #DCDFE2;
        padding: 10px 8px;
        white-space: nowrap;
    }

    .table-clean tbody td {
        font-size: 0.86rem;
        padding: 12px 8px;
        border-bottom: 1px solid #F0F2EF;
        vertical-align: middle;
    }

    .table-clean tbody tr:last-child td {
        border-bottom: none;
    }

    .badge-soft {
        display: inline-block;
        background-color: #DCE9DD;
        color: #183A2A;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .badge-nonaktif {
        background-color: #ECEFED;
        color: #5D6E62;
    }

    .btn-outline-soft {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.78rem;
        padding: 5px 12px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-outline-soft:hover {
        background-color: #F2F4F2;
    }

    .btn-outline-hapus:hover {
        background-color: #DC3545;
        border-color: #DC3545;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
    <div class="page-header mb-4">
        <h1>Kelola Membership</h1>
        <button type="button" class="btn-primary-green" data-bs-toggle="modal" data-bs-target="#modalTambahVoucher">
            Tambah Voucher
        </button>
    </div>

    <!-- 4 Kartu Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Total member</div>
                <div class="stat-value">{{ $totalMember }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Bronze</div>
                <div class="stat-value">{{ $totalBronze }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Silver</div>
                <div class="stat-value">{{ $totalSilver }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Gold</div>
                <div class="stat-value">{{ $totalGold }}</div>
            </div>
        </div>
    </div>

    <!-- Pengaturan Level & Voucher Diskon -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6">
            <div class="card-panel h-100">
                <h5 class="fw-bold mb-3" style="font-size: 1rem;">Pengaturan Level</h5>
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Level</th>
                                <th>Syarat poin</th>
                                <th>Benefit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($levels as $lvl)
                                <tr>
                                    <td class="fw-bold">{{ $lvl->Nama_Level }}</td>
                                    <td>{{ $lvl->Syarat_Poin }} poin</td>
                                    <td class="small">{{ $lvl->Benefit }}</td>
                                    <td>
                                        <button type="button" class="btn-outline-soft" data-bs-toggle="modal" data-bs-target="#modalEditLevel{{ $lvl->ID_Level }}">
                                            Edit
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalEditLevel{{ $lvl->ID_Level }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0">
                                            <form action="{{ route('admin.membership.level.update', $lvl->ID_Level) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Level {{ $lvl->Nama_Level }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">Syarat Poin</label>
                                                        <input type="number" name="Syarat_Poin" class="form-control" value="{{ $lvl->Syarat_Poin }}" min="0" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-semibold small">Benefit</label>
                                                        <textarea name="Benefit" class="form-control" rows="2" required>{{ $lvl->Benefit }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn-primary-green">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card-panel h-100">
                <h5 class="fw-bold mb-3" style="font-size: 1rem;">Voucher Diskon</h5>
                <div class="table-responsive">
                    <table class="table table-clean mb-0">
                        <thead>
                            <tr>
                                <th>Nama voucher</th>
                                <th>Poin dibutuhkan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vouchers as $v)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $v->Nama_Voucher }}</div>
                                        <div class="text-muted small">Diskon Rp {{ number_format($v->Nominal_Diskon, 0, ',', '.') }}</div>
                                    </td>
                                    <td>{{ $v->Poin_Dibutuhkan }}</td>
                                    <td>
                                        <span class="badge-soft {{ $v->Status_Aktif ? '' : 'badge-nonaktif' }}">
                                            {{ $v->Status_Aktif ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn-outline-soft" data-bs-toggle="modal" data-bs-target="#modalEditVoucher{{ $v->ID_Voucher }}">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.membership.voucher.destroy', $v->ID_Voucher) }}" method="POST" onsubmit="return confirm('Hapus voucher {{ $v->Nama_Voucher }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-outline-soft btn-outline-hapus">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalEditVoucher{{ $v->ID_Voucher }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0">
                                            <form action="{{ route('admin.membership.voucher.update', $v->ID_Voucher) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Voucher</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">Nama Voucher</label>
                                                        <input type="text" name="Nama_Voucher" class="form-control" value="{{ $v->Nama_Voucher }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">Nominal Diskon (Rp)</label>
                                                        <input type="number" name="Nominal_Diskon" value="{{ (int) $v->Nominal_Diskon }}" class="form-control" required min="0">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">Poin Dibutuhkan</label>
                                                        <input type="number" name="Poin_Dibutuhkan" class="form-control" value="{{ $v->Poin_Dibutuhkan }}" min="0" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-semibold small">Status</label>
                                                        <select name="Status_Aktif" class="form-select">
                                                            <option value="1" {{ $v->Status_Aktif ? 'selected' : '' }}>Aktif</option>
                                                            <option value="0" {{ !$v->Status_Aktif ? 'selected' : '' }}>Nonaktif</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn-primary-green">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada voucher diskon.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Member -->
    <div class="card-panel">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold mb-0" style="font-size: 1rem;">Daftar Member</h5>
            <form action="{{ route('admin.membership.index') }}" method="GET">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama atau email" style="min-width: 240px; border-radius: 8px;">
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-clean mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th>Poin</th>
                        <th>Total transaksi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarMember as $m)
                        <tr>
                            <td class="fw-semibold">{{ $m->Nama }}</td>
                            <td>{{ $m->Email }}</td>
                            <td><span class="badge-soft">{{ $m->Level }}</span></td>
                            <td class="fw-semibold">{{ $m->Poin_Loyalitas }}</td>
                            <td>Rp {{ number_format($m->Total_Transaksi, 0, ',', '.') }}</td>
                            <td>
                                <button type="button" class="btn-outline-soft" data-bs-toggle="modal" data-bs-target="#modalPoin{{ $m->ID_User }}">
                                    Ubah Poin
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalPoin{{ $m->ID_User }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                <div class="modal-content rounded-4 border-0">
                                    <form action="{{ route('admin.membership.poin.update', $m->ID_User) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Ubah Poin Member</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="small text-muted mb-2">{{ $m->Nama }}</div>
                                            <label class="form-label fw-semibold small">Poin Loyalitas</label>
                                            <input type="number" name="Poin_Loyalitas" class="form-control" value="{{ $m->Poin_Loyalitas }}" min="0" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn-primary-green btn-sm">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data member.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Voucher -->
    <div class="modal fade" id="modalTambahVoucher" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <form action="{{ route('admin.membership.voucher.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Voucher Diskon</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Voucher</label>
                            <input type="text" name="Nama_Voucher" class="form-control" placeholder="Contoh: Diskon Wedding 100K" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nominal Diskon (Rp)</label>
                            <input type="number" name="Nominal_Diskon" class="form-control" min="0" placeholder="100000" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Poin Dibutuhkan</label>
                            <input type="number" name="Poin_Dibutuhkan" class="form-control" min="0" placeholder="50" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small">Status</label>
                            <select name="Status_Aktif" class="form-select">
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-primary-green">Simpan Voucher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection