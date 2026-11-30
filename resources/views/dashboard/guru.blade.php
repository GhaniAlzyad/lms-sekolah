@extends('layouts.app')

@section('content')
<style>
    .hero-guru {
        background: linear-gradient(135deg, #064e3b 0%, #0f5132 52%, #198754 100%);
        border-radius: 1.15rem;
        position: relative;
        overflow: hidden;
    }
    .hero-guru::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.13) 0%, transparent 70%);
        top: -90px;
        right: -50px;
    }
    .class-card {
        border-radius: 1rem;
        border: 1px solid rgba(15, 81, 50, 0.1) !important;
        transition: all 0.22s ease;
        background: #ffffff;
        overflow: hidden;
    }
    .class-card:hover {
        transform: translateY(-5px);
        border-color: #157347 !important;
        box-shadow: 0 14px 28px rgba(15, 81, 50, 0.12) !important;
    }
    .class-accent-mts {
        height: 4px;
        background: linear-gradient(90deg, #0d6efd, #38bdf8);
    }
    .class-accent-ma {
        height: 4px;
        background: linear-gradient(90deg, #0f5132, #20c997);
    }
    .mapel-icon {
        width: 42px;
        height: 42px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .filter-pill.active {
        background-color: #157347 !important;
        color: #ffffff !important;
        border-color: #157347 !important;
    }
</style>

{{-- Hero Banner Guru --}}
<div class="hero-guru text-white p-4 mb-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative z-1">
        <div>
            <span class="badge bg-warning text-dark fw-semibold px-3 py-1 rounded-pill mb-2">
                <i class="bi bi-person-workspace me-1"></i> Portal Tenaga Pendidik • ARROJA
            </span>
            <h4 class="fw-bold mb-1">Assalamu'alaikum, {{ Auth::user()->name }}</h4>
            <p class="text-white-50 small mb-0">
                Anda mengampu <strong class="text-white">{{ count($mapels) }} rombongan belajar</strong> pada semester ini. Kelola materi, presensi, dan ujian CBT dari satu tempat.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 px-3 py-2">
                <div class="small text-white-50" style="font-size: 0.7rem;">TOTAL KELAS</div>
                <div class="fw-bold fs-5 text-white">{{ count($mapels) }} <span class="fs-6 fw-normal text-white-50">Rombel</span></div>
            </div>

            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 px-3 py-2">
                <div class="small text-white-50" style="font-size: 0.7rem;">TUGAS PERLU DINILAI</div>
                <div class="fw-bold fs-5 {{ $tugasBelumDinilai > 0 ? 'text-warning' : 'text-white' }}">
                    {{ $tugasBelumDinilai }} <span class="fs-6 fw-normal text-white-50">Submisi</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Header & Filter Jenjang --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h6 class="fw-bold text-dark mb-0">
        <i class="bi bi-easel2-fill text-success me-1"></i> Ruang Mengajar Guru
    </h6>

    @if(count($mapels) > 0)
    <div class="btn-group btn-group-sm" role="group" aria-label="Filter Jenjang">
        <button type="button" class="btn btn-outline-success filter-pill active fw-semibold" onclick="filterKelas('ALL', this)">
            Semua ({{ count($mapels) }})
        </button>
        <button type="button" class="btn btn-outline-success filter-pill fw-semibold" onclick="filterKelas('MTS', this)">
            MTs ({{ $mapels->where('unit', 'MTs')->count() }})
        </button>
        <button type="button" class="btn btn-outline-success filter-pill fw-semibold" onclick="filterKelas('MA', this)">
            MA ({{ $mapels->where('unit', 'MA')->count() }})
        </button>
    </div>
    @endif
</div>

{{-- Grid Kartu Kelas Mengajar --}}
<div class="row g-3 mb-4" id="gridKelasGuru">
    @forelse($mapels as $m)
        @php
            $isMTs = strtoupper($m->unit) === 'MTS';
        @endphp
        <div class="col-md-6 col-lg-4 kelas-item" data-unit="{{ strtoupper($m->unit) }}">
            <div class="card class-card shadow-sm h-100">
                <div class="{{ $isMTs ? 'class-accent-mts' : 'class-accent-ma' }}"></div>
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge {{ $isMTs ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }} rounded-pill px-2 py-1 fw-semibold">
                                <i class="bi bi-building me-1"></i> {{ $m->unit }} • {{ $m->nama_kelas }}
                            </span>
                            <div class="mapel-icon {{ $isMTs ? 'bg-primary-subtle text-primary' : 'bg-success-subtle text-success' }}">
                                <i class="bi bi-journal-code"></i>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark mb-3" style="line-height: 1.4;">
                            {{ $m->nama_mapel }}
                        </h6>
                    </div>

                    <div class="d-grid gap-2 pt-2 border-top">
                        <a href="{{ route('guru.kelas.show', $m->id) }}" class="btn btn-sm btn-success fw-semibold">
                            <i class="bi bi-folder2-open me-1"></i> Materi & Tugas
                        </a>
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('guru.presensi.index', $m->id) }}" class="btn btn-sm btn-outline-secondary w-100 fw-medium">
                                    <i class="bi bi-calendar-check me-1"></i> Presensi
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('guru.ujian.index', $m->id) }}" class="btn btn-sm btn-outline-primary w-100 fw-medium">
                                    <i class="bi bi-pc-display me-1"></i> Ujian CBT
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5">
                <div class="text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2 text-success opacity-50"></i>
                    Belum ada mata pelajaran yang di-plotting untuk akun Anda. Hubungi Operator Sekolah.
                </div>
            </div>
        </div>
    @endforelse
</div>

{{-- Bagian Khusus Wali Kelas (Tampil otomatis jika guru adalah Wali Kelas) --}}
@if($kelasPerwalian)
<div class="card border-0 shadow-sm mt-2" style="border-left: 4px solid #157347 !important;">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="mapel-icon bg-warning-subtle text-warning-emphasis" style="width: 50px; height: 50px;">
                    <i class="bi bi-award-fill fs-4"></i>
                </div>
                <div>
                    <span class="badge bg-warning-subtle text-warning-emphasis mb-1">Tugas Tambahan • Wali Kelas</span>
                    <h5 class="fw-bold text-dark mb-0">
                        Kelas Perwalian: {{ $kelasPerwalian->unit }} • {{ $kelasPerwalian->nama_kelas }}
                    </h5>
                    <small class="text-muted">Total {{ count($siswaPerwalian) }} siswa terdaftar dalam rombel perwalian Anda.</small>
                </div>
            </div>

            <a href="{{ route('guru.wali_kelas.rekap') }}" class="btn btn-sm btn-outline-success fw-semibold px-3 py-2">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Buka Rekap Presensi Wali Kelas →
            </a>
        </div>
    </div>
</div>
@endif

<script>
function filterKelas(unit, btn) {
    document.querySelectorAll('.filter-pill').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');

    const targetUnit = unit.toUpperCase();
    document.querySelectorAll('.kelas-item').forEach(card => {
        const cardUnit = (card.getAttribute('data-unit') || '').toUpperCase();
        if (targetUnit === 'ALL' || cardUnit === targetUnit) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>
@endsection