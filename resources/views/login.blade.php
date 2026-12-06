<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Raport Asrama | Pesantren Modern Khalifah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f5132 0%, #198754 55%, #209c64 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            max-width: 900px;
            width: 100%;
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.22);
        }
        .brand-side {
            background: linear-gradient(160deg, #0b3d26 0%, #146c43 100%);
            color: #ffffff;
        }
        .form-control {
            border-radius: 12px;
            padding: 11px 14px;
            border-color: #dce5e0;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.15);
        }
        .btn-login {
            border-radius: 12px;
            padding: 11px 16px;
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="card login-card">
    <div class="row g-0">
        <div class="col-md-5 brand-side p-4 p-lg-5 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    @if(file_exists(public_path('images/logo_pesantren.png')))
                        <img src="{{ asset('images/logo_pesantren.png') }}" alt="Logo Pesantren" style="height: 54px;" class="bg-white rounded-circle p-1 shadow-sm">
                    @endif
                    <div>
                        <div class="small text-uppercase fw-semibold opacity-75">Sistem Informasi</div>
                        <div class="fw-bold fs-6">E-Raport Asrama</div>
                    </div>
                </div>
                <h4 class="fw-bold mb-3">Pesantren Modern Khalifah</h4>
                <p class="small opacity-75 mb-4">
                    Pengelolaan terpadu evaluasi pembinaan 40 indikator karakter, nilai imtihan, rekapitulasi sidang pleno, rekam jejak antar-semester, dan pencetakan raport resmi ber-QR Code.
                </p>
            </div>
            <div class="small opacity-75 border-top border-light border-opacity-25 pt-3">
                Jenjang SMP & SMA • Kabupaten Sukabumi
            </div>
        </div>

        <div class="col-md-7 bg-white p-4 p-lg-5 d-flex flex-column justify-content-center">
            <h4 class="fw-bold text-dark mb-1">Assalamu'alaikum</h4>
            <p class="text-muted small mb-4">Silakan masuk menggunakan akun Admin atau Musrif/Musrifah.</p>

            @if(session('error'))
                <div class="alert alert-danger rounded-3 py-2 small">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                    <input type="email" name="email" class="form-control" placeholder="contoh: admin@khalifah.sch.id" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-success btn-login w-100 shadow-sm">Masuk ke Dashboard</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>