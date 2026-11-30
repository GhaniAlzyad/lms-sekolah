@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <span class="badge bg-success-subtle text-success mb-1">
            <i class="bi bi-building me-1"></i> {{ $mapel->unit }} • {{ $mapel->nama_kelas }}
        </span>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-pc-display text-success me-1"></i> Ujian Berbasis Komputer (CBT): {{ $mapel->nama_mapel }}
        </h4>
    </div>
    <a href="{{ route('guru.kelas.show', $mapel->id) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Kelas
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2 small shadow-sm">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger py-2 small shadow-sm">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger py-2 small shadow-sm">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
    </div>
@endif

{{-- Form Buat Jadwal Ujian --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold text-success">
        <i class="bi bi-plus-circle-fill me-1"></i> Buat Jadwal Ujian Baru
    </div>
    <div class="card-body">
        <form action="{{ route('guru.ujian.store', $mapel->id) }}" method="POST" novalidate>
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Judul Ujian <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control form-control-sm" value="{{ old('judul') }}" placeholder="Contoh: Penilaian Tengah Semester (PTS)" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Durasi (Menit) <span class="text-danger">*</span></label>
                    <input type="number" name="durasi_menit" class="form-control form-control-sm" value="{{ old('durasi_menit', 60) }}" min="1" max="300" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Waktu Mulai (WIB) <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_mulai" class="form-control form-control-sm" value="{{ old('waktu_mulai') }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Waktu Selesai (WIB) <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_selesai" class="form-control form-control-sm" value="{{ old('waktu_selesai') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Tata Tertib / Instruksi Ujian (Opsional)</label>
                    <textarea name="deskripsi" rows="2" class="form-control form-control-sm" placeholder="Contoh: Kerjakan dengan jujur. Dilarang membuka tab lain selama ujian berlangsung.">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                    <div class="d-flex flex-wrap gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="acak_soal" id="acakSoal" {{ old('acak_soal', true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="acakSoal">Acak urutan soal per siswa</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tampilkan_nilai" id="tampilNilai" {{ old('tampilkan_nilai', true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="tampilNilai">Tampilkan skor PG setelah selesai</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">
                        Simpan & Lanjut Isi Soal <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Ujian --}}
@forelse($ujians as $u)
<div class="card border-0 shadow-sm mb-3" style="border-left: 4px solid {{ $u->is_active ? '#157347' : '#94a3b8' }} !important;">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    @if($u->is_active)
                        <span class="badge bg-success">
                            <i class="bi bi-broadcast me-1"></i> Aktif / Terbit
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="bi bi-file-earmark-text me-1"></i> Draft (Belum Tampil di Siswa)
                        </span>
                    @endif
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-stopwatch me-1 text-primary"></i> {{ $u->durasi_menit }} Menit
                    </span>
                    <span class="badge bg-light text-dark border">
                        <i class="bi bi-list-ol me-1 text-success"></i> {{ $u->jumlah_soal }} Soal
                    </span>
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                        <i class="bi bi-check2-circle me-1"></i> {{ $u->jumlah_peserta_selesai }} Siswa Selesai
                    </span>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $u->judul }}</h5>
                @if($u->deskripsi)
                    <p class="small text-muted mb-1">{{ $u->deskripsi }}</p>
                @endif
                <div class="small text-muted">
                    <i class="bi bi-calendar-range me-1"></i> Jadwal Akses:
                    <strong>{{ \Carbon\Carbon::parse($u->waktu_mulai)->format('d M Y, H:i') }}</strong> s/d
                    <strong>{{ \Carbon\Carbon::parse($u->waktu_selesai)->format('d M Y, H:i') }} WIB</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('guru.ujian.hasil', $u->id) }}" class="btn btn-sm btn-success fw-semibold">
                    <i class="bi bi-bar-chart-fill me-1"></i> Hasil & Koreksi ({{ $u->jumlah_peserta_selesai }})
                </a>

                <a href="{{ route('guru.ujian.soal', $u->id) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    <i class="bi bi-list-check me-1"></i> Kelola Soal ({{ $u->jumlah_soal }})
                </a>

                <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#editUjian{{ $u->id }}">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </button>

                <form action="{{ route('guru.ujian.toggle_aktif', $u->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }} fw-semibold">
                        @if($u->is_active)
                            <i class="bi bi-pause-circle me-1"></i> Tarik ke Draft
                        @else
                            <i class="bi bi-rocket-takeoff me-1"></i> Terbitkan Ujian
                        @endif
                    </button>
                </form>

                <form action="{{ route('guru.ujian.destroy', $u->id) }}" method="POST"
                      onsubmit="return confirm('Hapus jadwal ujian ini beserta seluruh soal dan hasil siswa?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Ujian">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
<div class="card border-0 shadow-sm text-center text-muted py-5">
    <div>
        <i class="bi bi-pc-display fs-1 d-block mb-2 text-success opacity-50"></i>
        Belum ada jadwal ujian CBT untuk mata pelajaran ini.
    </div>
</div>
@endforelse

{{-- Modal Edit Jadwal Ujian --}}
@foreach($ujians as $u)
<div class="modal fade" id="editUjian{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('guru.ujian.update', $u->id) }}" method="POST" class="modal-content" novalidate>
            @csrf
            @method('PUT')
            <div class="modal-header py-2 bg-light">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-pencil-square text-warning me-1"></i> Edit Jadwal & Pengaturan Ujian
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Ujian <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control form-control-sm" value="{{ $u->judul }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Durasi (Menit) <span class="text-danger">*</span></label>
                        <input type="number" name="durasi_menit" class="form-control form-control-sm" value="{{ $u->durasi_menit }}" min="1" max="300" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Waktu Mulai (WIB) <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="waktu_mulai" class="form-control form-control-sm"
                               value="{{ \Carbon\Carbon::parse($u->waktu_mulai)->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Waktu Selesai (WIB) <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="waktu_selesai" class="form-control form-control-sm"
                               value="{{ \Carbon\Carbon::parse($u->waktu_selesai)->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Tata Tertib / Instruksi Ujian (Opsional)</label>
                        <textarea name="deskripsi" rows="2" class="form-control form-control-sm">{{ $u->deskripsi }}</textarea>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="acak_soal" id="editAcakSoal{{ $u->id }}" {{ $u->acak_soal ? 'checked' : '' }}>
                            <label class="form-check-label small" for="editAcakSoal{{ $u->id }}">Acak urutan soal per siswa</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tampilkan_nilai" id="editTampilNilai{{ $u->id }}" {{ $u->tampilkan_nilai ? 'checked' : '' }}>
                            <label class="form-check-label small" for="editTampilNilai{{ $u->id }}">Tampilkan skor PG setelah selesai</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection