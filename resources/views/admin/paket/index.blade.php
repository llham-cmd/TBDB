@extends('admin.layouts.app')

@section('title', 'Kelola Paket Fotografi - Admin Taman Indah Fotografi')

@push('styles')
<style>
    .btn-outline-soft {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.82rem;
        padding: 6px 14px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-outline-soft:hover {
        background-color: #F2F4F2;
    }

    .btn-outline-hapus {
        background-color: #FFFFFF;
        border: 1px solid #DCDFE2;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.82rem;
        padding: 6px 14px;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-outline-hapus:hover {
        background-color: #DC3545;
        border-color: #DC3545;
        color: #FFFFFF;
    }

    .table thead th {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--text-dark);
        border-bottom: 1px solid var(--border-soft);
        padding: 12px 10px;
    }

    .table tbody td {
        padding: 16px 10px;
        vertical-align: middle;
        border-bottom: 1px solid #F0F2EF;
        font-size: 0.9rem;
    }

    .paket-thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        object-fit: cover;
        background-color: var(--sage-placeholder);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        color: #5D6E62;
        flex-shrink: 0;
    }

    .badge-kategori {
        background-color: var(--sage-placeholder);
        color: var(--sidebar-bg);
        font-weight: 600;
        font-size: 0.76rem;
        padding: 5px 12px;
        border-radius: 20px;
    }

    .form-label-sm {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Kelola Paket Fotografi</h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn-outline-green" data-bs-toggle="modal" data-bs-target="#modalKelolaKategori">
                Kelola Kategori
            </button>
            <button type="button" class="btn-primary-green" onclick="resetFormPaket()">
                Tambah Paket Baru
            </button>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-12 col-xl-8">
            <div class="card-panel">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nama paket</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarPaket as $paket)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($paket->Foto_Cover)
                                                <img src="{{ asset('storage/' . $paket->Foto_Cover) }}" alt="{{ $paket->Nama_Paket }}" class="paket-thumb">
                                            @else
                                                <div class="paket-thumb">Foto</div>
                                            @endif
                                            <div>
                                                <div class="fw-semibold">{{ $paket->Nama_Paket }}</div>
                                                <div class="text-muted small">{{ $paket->Jumlah }} {{ $paket->Satuan }} &bull; {{ $paket->Status_Aktif ? 'Tersedia' : 'Nonaktif' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-kategori">{{ $paket->kategori->Nama_Kategori ?? '-' }}</span>
                                    </td>
                                    <td class="fw-semibold">Rp {{ number_format($paket->Harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button type="button"
                                                    class="btn-outline-soft"
                                                    data-id="{{ $paket->ID_Paket }}"
                                                    data-nama="{{ $paket->Nama_Paket }}"
                                                    data-kategori="{{ $paket->ID_Kategori }}"
                                                    data-deskripsi="{{ $paket->Deskripsi }}"
                                                    data-jumlah="{{ $paket->Jumlah }}"
                                                    data-satuan="{{ $paket->Satuan }}"
                                                    data-status="{{ $paket->Status_Aktif ? '1' : '0' }}"
                                                    data-harga="{{ (int) round($paket->Harga) }}"
                                                    onclick="isiFormEdit(this)">
                                                Edit
                                            </button>
                                            <button type="button"
                                                    class="btn-outline-hapus"
                                                    data-id="{{ $paket->ID_Paket }}"
                                                    data-nama="{{ $paket->Nama_Paket }}"
                                                    onclick="konfirmasiHapus(this)">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        Belum ada paket fotografi. Silakan isi form di samping kanan untuk menambahkan paket baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card-panel mb-3">
                <h5 class="fw-bold mb-3" id="formCardTitle">Tambah / Ubah Paket</h5>

                <form id="paketForm" action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="mb-3">
                        <label class="form-label-sm">Nama paket</label>
                        <input type="text" name="Nama_Paket" id="inputNama" class="form-control form-control-sm" placeholder="Maks. 100 karakter" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-sm">Kategori</label>
                        <select name="ID_Kategori" id="inputKategori" class="form-select form-select-sm" required>
                            <option value="">Pilih dari daftar kategori</option>
                            @foreach($daftarKategori as $kat)
                                <option value="{{ $kat->ID_Kategori }}">{{ $kat->Nama_Kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-sm">Deskripsi</label>
                        <textarea name="Deskripsi" id="inputDeskripsi" class="form-control form-control-sm" rows="2" placeholder="Deskripsi paket" required></textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label-sm">Jumlah</label>
                            <input type="number" name="Jumlah" id="inputJumlah" class="form-control form-control-sm" value="1" min="1" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label-sm">Satuan</label>
                            <input type="text" name="Satuan" id="inputSatuan" class="form-control form-control-sm" value="Sesi" placeholder="Sesi/Jam" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label-sm">Status</label>
                            <select name="Status_Aktif" id="inputStatus" class="form-select form-select-sm" required>
                                <option value="1">Tersedia</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-sm">Harga</label>
                        <input type="number" name="Harga" id="inputHarga" class="form-control form-control-sm" min="0" placeholder="Rp (tidak boleh minus)" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-sm">Foto cover</label>
                        <input type="file" name="Foto_Cover" id="inputFoto" class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                        <small class="text-muted" id="fotoHint" style="font-size: 0.74rem;">jpg, jpeg, png, maks. 10 MB</small>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn-primary-green" id="btnSubmitPaket">Simpan</button>
                        <button type="button" class="btn-outline-soft d-none" id="btnBatalEdit" onclick="resetFormPaket()">Batal Edit</button>
                    </div>
                </form>
            </div>

            <div class="card-panel d-none" id="boxKonfirmasiHapus">
                <h6 class="fw-bold mb-1">Hapus paket ini?</h6>
                <p class="text-muted small mb-3" id="teksKonfirmasiHapus">Paket yang dihapus tidak dapat dikembalikan.</p>
                <form id="formHapusPaket" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-primary-green py-2 px-3">Ya, Hapus</button>
                    <button type="button" class="btn-outline-soft" onclick="tutupKonfirmasiHapus()">Batal</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal CRUD Kategori -->
    <div class="modal fade" id="modalKelolaKategori" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Kelola Kategori Layanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.kategori.store') }}" method="POST" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-4">
                            <input type="text" name="Nama_Kategori" class="form-control" placeholder="Nama Kategori Baru" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="Deskripsi" class="form-control" placeholder="Deskripsi singkat (opsional)">
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn-primary-green">Tambah Kategori</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center" style="width: 120px;">Jumlah Paket</th>
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daftarKategori as $kat)
                                    <tr>
                                        <td>
                                            <form id="formEditKat{{ $kat->ID_Kategori }}" action="{{ route('admin.kategori.update', $kat->ID_Kategori) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                            </form>
                                            <input type="text"
                                                   name="Nama_Kategori"
                                                   form="formEditKat{{ $kat->ID_Kategori }}"
                                                   class="form-control form-control-sm"
                                                   value="{{ $kat->Nama_Kategori }}"
                                                   required>
                                        </td>
                                        <td>
                                            <input type="text"
                                                   name="Deskripsi"
                                                   form="formEditKat{{ $kat->ID_Kategori }}"
                                                   class="form-control form-control-sm"
                                                   value="{{ $kat->Deskripsi }}">
                                        </td>
                                        <td class="text-center">{{ $kat->paket_count ?? 0 }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="submit" form="formEditKat{{ $kat->ID_Kategori }}" class="btn btn-sm btn-success">Update</button>
                                                <form action="{{ route('admin.kategori.destroy', $kat->ID_Kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $kat->Nama_Kategori }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const paketForm     = document.getElementById('paketForm');
    const storeUrl      = "{{ route('admin.paket.store') }}";
    const updateUrlTpl  = "{{ route('admin.paket.update', ['id' => 999999]) }}";
    const destroyUrlTpl = "{{ route('admin.paket.destroy', ['id' => 999999]) }}";

    function resetFormPaket() {
        document.getElementById('formCardTitle').textContent = 'Tambah Paket Baru';
        paketForm.action = storeUrl;
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('inputNama').value = '';
        document.getElementById('inputKategori').value = '';
        document.getElementById('inputDeskripsi').value = '';
        document.getElementById('inputJumlah').value = '1';
        document.getElementById('inputSatuan').value = 'Sesi';
        document.getElementById('inputStatus').value = '1';
        document.getElementById('inputHarga').value = '';
        document.getElementById('inputFoto').value = '';
        document.getElementById('inputFoto').required = true;
        document.getElementById('fotoHint').textContent = 'jpg, jpeg, png, maks. 10 MB (wajib)';
        document.getElementById('btnSubmitPaket').textContent = 'Simpan';
        document.getElementById('btnBatalEdit').classList.add('d-none');
        document.getElementById('inputNama').focus();
    }

    function isiFormEdit(button) {
        const d = button.dataset;
        document.getElementById('formCardTitle').textContent = 'Ubah Paket: ' + d.nama;
        paketForm.action = updateUrlTpl.replace('999999', d.id);
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('inputNama').value = d.nama;
        document.getElementById('inputKategori').value = d.kategori;
        document.getElementById('inputDeskripsi').value = d.deskripsi;
        document.getElementById('inputJumlah').value = d.jumlah;
        document.getElementById('inputSatuan').value = d.satuan;
        document.getElementById('inputStatus').value = d.status;
        document.getElementById('inputHarga').value = d.harga;
        document.getElementById('inputFoto').value = '';
        document.getElementById('inputFoto').required = false;
        document.getElementById('fotoHint').textContent = 'Opsional saat ubah (jpg, jpeg, png, maks. 10 MB)';
        document.getElementById('btnSubmitPaket').textContent = 'Simpan Perubahan';
        document.getElementById('btnBatalEdit').classList.remove('d-none');
        tutupKonfirmasiHapus();
        document.getElementById('inputNama').focus();
    }

    function konfirmasiHapus(button) {
        const id   = button.dataset.id;
        const nama = button.dataset.nama;
        const box  = document.getElementById('boxKonfirmasiHapus');
        document.getElementById('teksKonfirmasiHapus').textContent = 'Paket "' + nama + '" akan dihapus permanen.';
        document.getElementById('formHapusPaket').action = destroyUrlTpl.replace('999999', id);
        box.classList.remove('d-none');
    }

    function tutupKonfirmasiHapus() {
        document.getElementById('boxKonfirmasiHapus').classList.add('d-none');
    }
</script>
@endpush