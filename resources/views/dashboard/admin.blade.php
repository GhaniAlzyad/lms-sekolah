@extends('layouts.app')

@section('content')
<style>
    .hero-banner-green {
        background: linear-gradient(135deg, #064e3b 0%, #0f5132 52%, #198754 100%);
        border-radius: 1.15rem;
        position: relative;
        overflow: hidden;
    }
    .hero-banner-green::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
        top: -90px;
        right: -50px;
    }
    .stat-card {
        border-radius: 1rem;
        border: 1px solid rgba(15, 81, 50, 0.08) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(15, 81, 50, 0.1) !important;
    }
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .menu-card {
        border-radius: 1rem;
        border: 1px solid rgba(15, 81, 50, 0.1) !important;
        transition: all 0.22s ease;
        text-decoration: none;
        display: block;
        background: #ffffff;
        position: relative;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        border-color: #157347 !important;
        box-shadow: 0 14px 28px rgba(15, 81, 50, 0.13) !important;
    }
    .menu-card .arrow-hint {
        transition: transform 0.2s ease;
    }
    .menu-card:hover .arrow-hint {
        transform: translateX(4px);
    }
</style>

{{-- Hero Banner Sambutan --}}
<div class="hero-banner-green text-white p-4 mb-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative z-1">
        <div>
            <span class="badge bg-warning text-dark fw-semibold px-3 py-1 rounded-pill mb-2">
                <i class="bi bi-calendar2-week me-1"></i> Tahun Ajaran 2026/2027 • Semester Ganjil
            </span>
            <h4 class="fw-bold mb-1">Dashboard Operator ARROJA</h4>
            <p class="text-white-50 small mb-0">
                Pusat kendali data master guru, rombongan belajar MTs & MA, siswa, serta plotting mata pelajaran.
            </p>
        </div>
        <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 px-3 py-2">
            <div class="small text-white-50" style="font-size: 0.72rem;">STATUS SERVER</div>
            <div class="fw-bold text-warning small d-flex align-items-center gap-2">
                <span class="d-inline-block rounded-circle bg-warning" style="width: 8px; height: 8px;"></span>
                Aktif & Terhubung
            </div>
        </div>
    </div>
</div>

{{-- 4 Kartu Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Guru</div>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['guru'] }}</h2>
                    <small class="text-success fw-medium" style="font-size: 0.75rem;">Tenaga Pendidik</small>
                </div>
                <div class="icon-box bg-success-subtle text-success">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Siswa MTs ({{ $stats['kelas_mts'] }} Kelas)</div>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['siswa_mts'] }}</h2>
                    <small class="text-primary fw-medium" style="font-size: 0.75rem;">Jenjang Menengah Pertama</small>
                </div>
                <div class="icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Siswa MA ({{ $stats['kelas_ma'] }} Kelas)</div>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['siswa_ma'] }}</h2>
                    <small class="text-info fw-medium" style="font-size: 0.75rem;">Jenjang Menengah Atas</small>
                </div>
                <div class="icon-box bg-info-subtle text-info">
                    <i class="bi bi-building-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Mata Pelajaran</div>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['mapel'] }}</h2>
                    <small class="text-warning-emphasis fw-medium" style="font-size: 0.75rem;">Jadwal Terplotting</small>
                </div>
                <div class="icon-box bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Menu Manajemen Data Master --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="fw-bold text-dark mb-0">
        <i class="bi bi-grid-fill text-success me-1"></i> Menu Manajemen Data Master
    </h6>
    <span class="small text-muted d-none d-sm-inline">Urutan alur setup tahun ajaran</span>
</div>

<div class="row g-3">
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('admin.guru.index') }}" class="menu-card shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="icon-box bg-success-subtle text-success">
                    <i class="bi bi-person-badge-fill"></i>
                </span>
                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Langkah 1</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold text-dark mb-0">Data Guru</h6>
                <i class="bi bi-arrow-right text-success arrow-hint"></i>
            </div>
            <p class="small text-muted mb-0">Kelola akun, NUPTK, & hak akses pengajar MTs/MA</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="{{ route('admin.kelas.index') }}" class="menu-card shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="icon-box bg-primary-subtle text-primary">
                    <i class="bi bi-door-open-fill"></i>
                </span>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1">Langkah 2</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold text-dark mb-0">Data Kelas & Wali Kelas</h6>
                <i class="bi bi-arrow-right text-primary arrow-hint"></i>
            </div>
            <p class="small text-muted mb-0">Atur rombel kelas VII–XII & penunjukan wali kelas</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="{{ route('admin.siswa.index') }}" class="menu-card shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="icon-box bg-info-subtle text-info">
                    <i class="bi bi-people-fill"></i>
                </span>
                <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1">Langkah 3</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold text-dark mb-0">Data Siswa</h6>
                <i class="bi bi-arrow-right text-info arrow-hint"></i>
            </div>
            <p class="small text-muted mb-0">Input NISN, akun peserta didik, & penempatan kelas</p>
        </a>
    </div>

    <div class="col-md-6 col-lg-3">
        <a href="{{ route('admin.mapel.index') }}" class="menu-card shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <span class="icon-box bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-diagram-3-fill"></i>
                </span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1">Langkah 4</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold text-dark mb-0">Plotting Mata Pelajaran</h6>
                <i class="bi bi-arrow-right text-warning-emphasis arrow-hint"></i>
            </div>
            <p class="small text-muted mb-0">Hubungkan Guru pengampu, Mapel, & Rombel Kelas</p>
        </a>
    </div>
</div>
@endsection