<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-Learning ARROJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f3f7f5;
            background-image:
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.09) 0px, transparent 45%),
                radial-gradient(at 100% 100%, rgba(245, 158, 11, 0.06) 0px, transparent 45%);
            color: #1e293b;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(90deg, #064e3b 0%, #0f5132 55%, #157347 100%) !important;
            box-shadow: 0 4px 14px rgba(6, 78, 59, 0.14);
        }
        .card {
            border-radius: 0.9rem;
        }
        .btn {
            border-radius: 0.55rem;
        }
    </style>
</head>
<body>
    @auth
    @php
        $homeRoute = match (Auth::user()->role) {
            'admin' => route('admin.dashboard'),
            'guru'  => route('guru.dashboard'),
            'siswa' => route('siswa.dashboard'),
            default => url('/'),
        };
    @endphp
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ $homeRoute }}">
                <i class="bi bi-mortarboard-fill text-warning"></i>
                <span>LMS ARROJA</span>
            </a>
            <div class="d-flex flex-wrap align-items-center gap-2 text-white">
                <span class="me-2 small">
                    {{ Auth::user()->name }} 
                    <span class="badge bg-warning text-dark text-uppercase ms-1">{{ Auth::user()->role }}</span>
                </span>
                <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalGantiPassword">
                    <i class="bi bi-key-fill me-1"></i> Sandi
                </button>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container pb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @auth
    <div class="modal fade" id="modalGantiPassword" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <form action="{{ route('password.change') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header py-2 bg-light">
                    <h6 class="modal-title fw-bold">
                        <i class="bi bi-shield-lock-fill text-success me-1"></i> Ganti Kata Sandi
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kata Sandi Lama</label>
                        <input type="password" name="current_password" class="form-control form-control-sm" autocomplete="current-password" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="8" autocomplete="new-password" required>
                        <div class="form-text" style="font-size: 0.72rem;">Minimal 8 karakter, kombinasi huruf & angka.</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Ulangi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" class="form-control form-control-sm" minlength="8" autocomplete="new-password" required>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="submit" class="btn btn-sm btn-success w-100 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endauth
</body>
</html>