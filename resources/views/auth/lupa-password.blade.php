<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Taman Indah Fotografi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FAF8F5;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1A1F1C;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .auth-card {
            background-color: #FFFFFF;
            border: 1px solid #E5E7E3;
            border-radius: 18px;
            padding: 36px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 8px 28px rgba(24, 58, 42, 0.05);
        }
        .form-control {
            height: 44px;
            border-radius: 10px;
            border-color: #DCDFE2;
        }
        .form-control:focus {
            border-color: #2B5B3F !important;
            box-shadow: 0 0 0 0.2rem rgba(43, 91, 63, 0.2) !important;
        }
        .btn-green {
            background-color: #2B5B3F;
            color: #FFFFFF;
            font-weight: 700;
            height: 44px;
            border-radius: 10px;
            border: none;
            transition: all 0.2s;
        }
        .btn-green:hover {
            background-color: #183A2A;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="mb-4">
            <h3 class="fw-bold mb-1" style="color: #183A2A;">Lupa Password</h3>
            <p class="text-muted small mb-0">Pulihkan akun melalui email terdaftar.</p>
        </div>

        @if(!session('reset_email'))
            <!-- Tahap 1: Cek Email -->
            <h6 class="fw-bold mb-3">1. Cek Email</h6>
            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="email">Email terdaftar</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn-green w-100">Kirim</button>
            </form>
        @else
            <!-- Tahap 2: Password Baru -->
            <h6 class="fw-bold mb-3">2. Password Baru</h6>
            <div class="small text-muted mb-3">
                Akun: <strong>{{ session('reset_email') }}</strong>
            </div>
            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="password">Password baru</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold small" for="password_confirmation">Konfirmasi password</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           required>
                </div>
                <button type="submit" class="btn-green w-100">Simpan</button>
            </form>
        @endif

        <div class="text-center mt-4 small">
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #2B5B3F;">
                &larr; Kembali ke Halaman Masuk
            </a>
        </div>
    </div>
</body>
</html>