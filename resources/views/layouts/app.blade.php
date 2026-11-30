<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Learning ARROJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Letakkan di dalam tag <head> pada layouts/app.blade.php -->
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
<body class="bg-light">
    @auth
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">LMS ARROJA</a>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">
                    {{ Auth::user()->name }} 
                    <span class="badge bg-warning text-dark text-uppercase">{{ Auth::user()->role }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-sm btn-outline-light me-2" data-bs-toggle="modal" data-bs-target="#modalGantiPassword">🔑 Password</button>
                    <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
    @endauth

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @auth
<div class="modal fade" id="modalGantiPassword" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form action="{{ route('password.change') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">Ganti Password</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label small">Password Lama</label>
                    <input type="password" name="current_password" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Password Baru (Min. 6 Karakter)</label>
                    <input type="password" name="new_password" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Ulangi Password Baru</label>
                    <input type="password" name="new_password_confirmation" class="form-control form-control-sm" required>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button type="submit" class="btn btn-sm btn-success w-100">Simpan Password</button>
            </div>
        </form>
    </div>
</div>
@endauth
</body>
</html>