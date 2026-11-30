<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — LMS ARROJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background-color: #ecfdf5;
            background-image: 
                radial-gradient(at 15% 15%, rgba(16, 185, 129, 0.22) 0px, transparent 50%),
                radial-gradient(at 85% 85%, rgba(245, 158, 11, 0.16) 0px, transparent 50%),
                radial-gradient(at 80% 10%, rgba(13, 80, 60, 0.14) 0px, transparent 45%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%230d503c' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
        }
        .login-wrapper {
            max-width: 920px;
            width: 100%;
            border-radius: 1.25rem;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 81, 50, 0.14);
            background: #ffffff;
        }
        .brand-panel {
            background: linear-gradient(145deg, #0d503c 0%, #157347 55%, #198754 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
            padding: 2.75rem 2.25rem;
        }
        .brand-panel::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -80px;
            right: -70px;
        }
        .brand-panel::after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            bottom: -60px;
            left: -50px;
        }
        .feature-pill {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 0.75rem;
            padding: 0.65rem 0.9rem;
            font-size: 0.85rem;
            backdrop-filter: blur(4px);
        }
        .form-panel {
            padding: 2.75rem 2.5rem;
        }
        .form-control {
            padding: 0.65rem 0.9rem;
            border-radius: 0.6rem;
            border-color: #cbd5e1;
        }
        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.18);
        }
        .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            border-radius: 0.6rem;
        }
        .btn-login {
            background: linear-gradient(135deg, #157347 0%, #198754 100%);
            border: none;
            border-radius: 0.65rem;
            padding: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #115c39 0%, #157347 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(25, 135, 84, 0.28);
        }
        @media (max-width: 767.98px) {
            .brand-panel { padding: 1.75rem 1.5rem; }
            .form-panel { padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="row g-0">
        {{-- Kolom Kiri: Identitas & Informasi Portal --}}
        <div class="col-md-5 brand-panel d-flex flex-column justify-content-between">
            <div class="position-relative z-1">
                <span class="badge bg-warning text-dark fw-semibold px-3 py-2 rounded-pill mb-3">
                    🏫 MTs & MA ARROJA
                </span>
                <h2 class="fw-bold mb-2">LMS ARROJA</h2>
                <p class="text-white-50 small mb-4">
                    Sistem Manajemen Pembelajaran Digital terpadu untuk akses materi, pengumpulan tugas, presensi, dan ujian CBT.
                </p>

                <div class="d-none d-md-grid gap-2 mt-4">
                    <div class="feature-pill d-flex align-items-center gap-2">
                        <span>📚</span>
                        <span>Materi & Tugas Terstruktur</span>
                    </div>
                    <div class="feature-pill d-flex align-items-center gap-2">
                        <span>🖥️</span>
                        <span>Ujian Berbasis Komputer (CBT)</span>
                    </div>
                    <div class="feature-pill d-flex align-items-center gap-2">
                        <span>📊</span>
                        <span>Rekap Presensi & Nilai Real-Time</span>
                    </div>
                </div>
            </div>

            <div class="position-relative z-1 d-none d-md-block mt-4 pt-3 border-top border-white border-opacity-25">
                <small class="text-white-50">© {{ date('Y') }} LMS Arroja • Portal Akademik</small>
            </div>
        </div>

        {{-- Kolom Kanan: Form Login --}}
        <div class="col-md-7 form-panel d-flex flex-column justify-content-center">
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-1">Selamat Datang 👋</h4>
                <p class="text-muted small mb-0">Silakan masuk menggunakan nomor induk dan kata sandi akun Anda.</p>
            </div>

            {{-- Notifikasi Error Login --}}
            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    ⚠️ {{ $errors->first() }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success py-2 px-3 small rounded-3 mb-3">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nomor_induk" class="form-label small fw-semibold text-dark">
                        NISN / NUPTK / Username
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">🪪</span>
                        <input type="text"
                               id="nomor_induk"
                               name="nomor_induk"
                               class="form-control @error('nomor_induk') is-invalid @enderror"
                               value="{{ old('nomor_induk') }}"
                               placeholder="Masukkan Nomor Induk"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-semibold text-dark">
                        Kata Sandi
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">🔒</span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control"
                               placeholder="••••••••"
                               required>
                        <button type="button" class="btn btn-outline-secondary border-start-0"
                                style="border-color: #cbd5e1; border-radius: 0 0.6rem 0.6rem 0;"
                                onclick="togglePassword()" title="Tampilkan / Sembunyikan Sandi">
                            <span id="eyeIcon">👁️</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-login w-100 text-white">
                    Masuk ke Kelas →
                </button>
            </form>

            <div class="text-center mt-4 pt-2">
                <small class="text-muted">
                    Lupa kata sandi? Hubungi Admin Sekolah untuk reset akun.
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
    } else {
        input.type = 'password';
        icon.textContent = '👁️';
    }
}
</script>
</body>
</html>