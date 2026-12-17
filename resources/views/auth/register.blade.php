<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Taman Indah Fotography</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            background-color: #FAF8F5;
        }
        .auth-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .auth-left {
            background-color: #183A2A;
            color: #FFFFFF;
            padding: 48px 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-text {
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .auth-headline {
            font-size: 2.3rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 14px;
        }
        .auth-desc {
            font-size: 0.95rem;
            color: #D2DED5;
            max-width: 380px;
        }
        .auth-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            background-color: #FFFFFF;
            border: 1px solid #EBECE8;
            border-radius: 16px;
            padding: 32px;
        }
        .btn-submit {
            width: 100%;
            height: 44px;
            background-color: #FFFFFF;
            border: 1px solid #DCDFE2;
            color: #1A1F1C;
            border-radius: 9px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .btn-submit:hover {
            background-color: #2B5B3F;
            border-color: #2B5B3F;
            color: #FFFFFF;
        }
        @media (max-width: 768px) {
            .auth-wrapper { grid-template-columns: 1fr; }
            .auth-left { display: none; }
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-left">
        <div class="brand-text">TAMAN INDAH<br>FOTOGRAFI</div>
        <div>
            <h1 class="auth-headline">Daftar dan mulai<br>memesan sesi foto.</h1>
            <p class="auth-desc">Satu akun untuk memesan, membayar, dan memantau status pesanan.</p>
        </div>
        <div class="small" style="color:#A8BEB0;">&copy; 2026 Taman Indah Fotografi</div>
    </div>

    <div class="auth-right">
        <div class="auth-card">
            <h2 class="fw-bold mb-1" style="font-size:1.5rem;">Registrasi Akun</h2>
            <p class="text-muted small mb-4">Isi data diri untuk membuat akun baru.</p>

            <form action="{{ route('register.proses') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama lengkap</label>
                    <input type="text"
                           name="nama"
                           value="{{ old('nama') }}"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Nama lengkap"
                           style="height:42px;border-radius:8px;"
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="nama@email.com"
                           style="height:42px;border-radius:8px;"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nomor WhatsApp</label>
                    <input type="text"
                           name="no_hp"
                           value="{{ old('no_hp') }}"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           placeholder="08xxxxxxxxxx"
                           style="height:42px;border-radius:8px;"
                           required>
                    <div class="text-muted" style="font-size:0.72rem;">10 sampai 15 digit</div>
                    @error('no_hp')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Password"
                           style="height:42px;border-radius:8px;"
                           required>
                    <div class="text-muted" style="font-size:0.72rem;">Minimal 8 karakter: huruf, angka, dan karakter khusus</div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Daftar</button>
            </form>

            <div class="text-center small mt-3 text-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="fw-bold text-decoration-underline" style="color:#2B5B3F;">Masuk</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>