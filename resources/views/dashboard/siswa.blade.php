@extends('layouts.app')

@section('content')
<style>
    .hero-siswa {
        background: linear-gradient(135deg, #064e3b 0%, #0f5132 52%, #198754 100%);
        border-radius: 1.15rem;
        position: relative;
        overflow: hidden;
    }
    .hero-siswa::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.13) 0%, transparent 70%);
        top: -90px;
        right: -50px;
    }
    .presensi-card {
        border-radius: 1rem;
        border: 1px solid rgba(15, 81, 50, 0.08) !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
    }
    .presensi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(15, 81, 50, 0.08) !important;
    }
    .icon-circle {
        width: 38px;
        height: 38px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .mapel-card {
        border-radius: 1rem;
        border: 1px solid rgba(15, 81, 50, 0.1) !important;
        transition: all 0.22s ease;
        background: #ffffff;
        overflow: hidden;
    }
    .mapel-card:hover {
        transform: translateY(-5px);
        border-color: #157347 !important;
        box-shadow: 0 14px 28px rgba(15, 81, 50, 0.12) !important;
    }
    .mapel-accent {
        height: 4px;
        background: linear-gradient(90deg, #0f5132, #20c997);
    }
</style>

@php
    $tugasBelumKumpul = collect($tugasAktif)->whereNull('pengumpulan_id')->count();
@endphp

{{-- Hero Banner Sambutan Siswa --}}
<div class="hero-siswa text-white p-4 mb-4 shadow-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative z-1">
        <div>
            @if($kelasSiswa)
                <span class="badge bg-warning text-dark fw-semibold px-3 py-1 rounded-pill mb-2">
                    <i class="bi bi-mortarboard-fill me-1"></i> {{ $kelasSiswa->unit }} • Kelas {{ $kelasSiswa->nama_kelas }} ({{ $kelasSiswa->semester }})
                </span>
            @else
                <span class="badge bg-warning text-dark fw-semibold px-3 py-1 rounded-pill mb-2">
                    <i class="bi bi-mortarboard-fill me-1"></i> Portal Belajar Siswa • ARROJA
                </span>
            @endif
            <h4 class="fw-bold mb-1">Assalamu'alaikum, {{ Auth::user()->name }}</h4>
            <p class="text-white-50 small mb-0">
                Selamat belajar! Akses materi pelajaran, kumpulkan tugas tepat waktu, dan ikuti ujian CBT kelas Anda.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 px-3 py-2">
                <div class="small text-white-50" style="font-size: 0.7rem;">MATA PELAJARAN</div>
                <div class="fw-bold fs-5 text-white">{{ count($mapels) }} <span class="fs-6 fw-normal text-white-50">Mapel</span></div>
            </div>

            <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-3 px-3 py-2">
                <div class="small text-white-50" style="font-size: 0.7rem;">TUGAS AKTIF</div>
                <div class="fw-bold fs-5 {{ $tugasBelumKumpul > 0 ? 'text-warning' : 'text-white' }}">
                    {{ $tugasBelumKumpul }} <span class="fs-6 fw-normal text-white-50">Belum Selesai</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4 Kartu Rekap Presensi --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card presensi-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <div class="small text-muted fw-semibold">Hadir</div>
                    <h4 class="fw-bold text-success mb-0">{{ $rekapHadir['Hadir'] }}</h4>
                </div>
                <div class="icon-circle bg-success-subtle text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card presensi-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <div class="small text-muted fw-semibold">Izin</div>
                    <h4 class="fw-bold text-info mb-0">{{ $rekapHadir['Izin'] }}</h4>
                </div>
                <div class="icon-circle bg-info-subtle text-info">
                    <i class="bi bi-envelope-paper-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card presensi-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <div class="small text-muted fw-semibold">Sakit</div>
                    <h4 class="fw-bold text-warning-emphasis mb-0">{{ $rekapHadir['Sakit'] }}</h4>
                </div>
                <div class="icon-circle bg-warning-subtle text-warning-emphasis">
                    <i class="bi bi-bandaid-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card presensi-card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                    <div class="small text-muted fw-semibold">Alpa</div>
                    <h4 class="fw-bold text-danger mb-0">{{ $rekapHadir['Alpa'] }}</h4>
                </div>
                <div class="icon-circle bg-danger-subtle text-danger">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Jadwal Ujian CBT Kelas --}}
@if(isset($daftarUjian) && count($daftarUjian) > 0)
<div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #157347 !important;">
    <div class="card-header bg-white fw-bold text-success d-flex align-items-center justify-content-between">
        <span><i class="bi bi-pc-display me-1"></i> Jadwal Ujian CBT Kelas Anda</span>
        <span class="badge bg-success-subtle text-success rounded-pill">{{ count($daftarUjian) }} Ujian</span>
    </div>
    <div class="list-group list-group-flush">
        @foreach($daftarUjian as $u)
            @php
                $now = \Carbon\Carbon::now('Asia/Jakarta');
                $mulai = \Carbon\Carbon::parse($u->waktu_mulai, 'Asia/Jakarta');
                $selesai = \Carbon\Carbon::parse($u->waktu_selesai, 'Asia/Jakarta');
            @endphp
            <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $u->nama_mapel }}</span>
                        <strong class="text-dark">{{ $u->judul }}</strong>
                    </div>
                    <div class="small text-muted">
                        <i class="bi bi-clock me-1"></i> Jadwal: <strong>{{ $mulai->format('d M Y, H:i') }}</strong> s/d <strong>{{ $selesai->format('d M Y, H:i') }} WIB</strong>
                        • Durasi: <strong>{{ $u->durasi_menit }} Menit</strong>
                    </div>
                </div>
                <div>
                    @if($u->status_sesi === 'selesai')
                        <a href="{{ route('siswa.ujian.hasil', $u->id) }}" class="btn btn-sm btn-outline-success fw-semibold px-3">
                            <i class="bi bi-check-circle-fill me-1"></i> Selesai • Lihat Hasil
                        </a>
                    @elseif($u->status_sesi === 'mengerjakan')
                        <a href="{{ route('siswa.ujian.kerjakan', $u->id) }}" class="btn btn-sm btn-warning text-dark fw-bold px-3">
                            <i class="bi bi-play-fill me-1"></i> Lanjutkan Ujian
                        </a>
                    @elseif($now->lt($mulai))
                        <span class="badge bg-secondary-subtle text-secondary border py-2 px-3">
                            <i class="bi bi-hourglass-split me-1"></i> Belum Dimulai
                        </span>
                    @elseif($now->gt($selesai))
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-3">
                            <i class="bi bi-slash-circle me-1"></i> Waktu Terlewat
                        </span>
                    @else
                        <a href="{{ route('siswa.ujian.kerjakan', $u->id) }}" class="btn btn-sm btn-success fw-semibold px-3"
                           onclick="return confirm('Mulai ujian sekarang? Waktu hitung mundur ({{ $u->durasi_menit }} menit) akan langsung berjalan.')">
                            <i class="bi bi-rocket-takeoff-fill me-1"></i> Kerjakan Ujian
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Daftar Tugas Kelas --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold text-dark d-flex align-items-center justify-content-between">
        <span><i class="bi bi-clipboard-check-fill text-warning me-1"></i> Daftar Tugas Kelas Anda</span>
        @if($tugasBelumKumpul > 0)
            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">{{ $tugasBelumKumpul }} Perlu Dikerjakan</span>
        @endif
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush small">
            @forelse($tugasAktif as $t)
                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge bg-light text-dark border">{{ $t->nama_mapel }}</span>
                            <span class="fw-bold text-dark">{{ $t->judul }}</span>
                        </div>
                        <div class="text-muted" style="font-size: 0.78rem;">
                            <i class="bi bi-calendar-event me-1"></i> Batas waktu: <strong>{{ \Carbon\Carbon::parse($t->deadline)->format('d M Y, H:i') }} WIB</strong>
                        </div>
                    </div>
                    <div>
                        @if($t->pengumpulan_id)
                            <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-3">
                                <i class="bi bi-check2-all me-1"></i> Sudah Dikumpulkan {{ $t->nilai !== null ? '• Nilai: ' . $t->nilai : '' }}
                            </span>
                        @else
                            <a href="{{ route('siswa.kelas.show', $t->mapel_id) }}" class="btn btn-sm btn-warning text-dark fw-semibold px-3">
                                <i class="bi bi-pencil-square me-1"></i> Kerjakan Tugas
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-muted small">
                    <i class="bi bi-check2-circle fs-4 d-block mb-1 text-success opacity-50"></i>
                    Tidak ada tugas aktif saat ini.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Grid Mata Pelajaran Kelas --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="fw-bold text-dark mb-0">
        <i class="bi bi-journal-bookmark-fill text-success me-1"></i> Mata Pelajaran Kelas {{ $kelasSiswa->nama_kelas ?? '' }}
    </h6>
    <span class="small text-muted">{{ count($mapels) }} Mata Pelajaran</span>
</div>

<div class="row g-3">
    @forelse ($mapels as $mapel)
        <div class="col-md-6 col-lg-4">
            <div class="card mapel-card shadow-sm h-100">
                <div class="mapel-accent"></div>
                <div class="card-body d-flex flex-column justify-content-between p-3">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 fw-semibold">
                                {{ $kelasSiswa->unit ?? 'ARROJA' }} • {{ $kelasSiswa->nama_kelas ?? '' }}
                            </span>
                            <div class="icon-circle bg-success-subtle text-success">
                                <i class="bi bi-book-half"></i>
                            </div>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" style="line-height: 1.4;">{{ $mapel->nama_mapel }}</h6>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-person-badge me-1"></i> {{ $mapel->nama_guru }}
                        </p>
                    </div>
                    <a href="{{ route('siswa.kelas.show', $mapel->id) }}" class="btn btn-sm btn-success w-100 fw-semibold">
                        Masuk Ruang Kelas <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm text-center py-5 text-muted">
                <div>
                    <i class="bi bi-journal-x fs-1 d-block mb-2 text-success opacity-50"></i>
                    Belum ada mata pelajaran untuk kelas Anda.
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection