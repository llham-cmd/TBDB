@extends('admin.layouts.app')

@section('title', 'Profil Akun - Admin Taman Indah Fotografi')

@section('content')
    <div class="page-header mb-4">
        <div>
            <h1 class="mb-1">Profil Akun</h1>
            <p class="text-muted small mb-0">Perbarui data pribadi dan password akun admin.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kartu Kiri: Ubah Data Diri -->
        <div class="col-12 col-lg-6">
            <div class="card-panel h-100">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Ubah Data Diri</h5>

                <form action="{{ route('admin.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="Nama">Nama lengkap</label>
                        <input type="text"
                               id="Nama"
                               name="Nama"
                               value="{{ old('Nama', $admin->Nama) }}"
                               class="form-control @error('Nama') is-invalid @enderror"
                               required>
                        @error('Nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="No_HP">Nomor kontak</label>
                        <input type="text"
                               id="No_HP"
                               name="No_HP"
                               value="{{ old('No_HP', $admin->No_HP) }}"
                               class="form-control @error('No_HP') is-invalid @enderror"
                               placeholder="08XXXXXXXXXX"
                               required>
                        @error('No_HP')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small" for="Alamat">Alamat</label>
                        <textarea id="Alamat"
                                  name="Alamat"
                                  rows="3"
                                  class="form-control @error('Alamat') is-invalid @enderror">{{ old('Alamat', $admin->Alamat) }}</textarea>
                        @error('Alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary-green w-100 py-2">Simpan Perubahan</button>
                </form>
            </div>
        </div>

        <!-- Kartu Kanan: Ubah Password -->
        <div class="col-12 col-lg-6">
            <div class="card-panel h-100">
                <h5 class="fw-bold mb-3" style="font-size: 1.05rem;">Ubah Password</h5>

                <form action="{{ route('admin.profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="password_lama">Password lama</label>
                        <input type="password"
                               id="password_lama"
                               name="password_lama"
                               class="form-control @error('password_lama') is-invalid @enderror"
                               placeholder="Password lama"
                               required>
                        @error('password_lama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="password_baru">Password baru</label>
                        <input type="password"
                               id="password_baru"
                               name="password_baru"
                               class="form-control @error('password_baru') is-invalid @enderror"
                               placeholder="Minimal 8 karakter"
                               required>
                        @error('password_baru')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small" for="password_baru_confirmation">Konfirmasi password baru</label>
                        <input type="password"
                               id="password_baru_confirmation"
                               name="password_baru_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               required>
                    </div>

                    <button type="submit" class="btn-primary-green w-100 py-2">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
@endsection