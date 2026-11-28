@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <span class="badge bg-info text-dark mb-1">{{ $mapel->unit }} • {{ $mapel->nama_kelas }}</span>
        <h4 class="fw-bold mb-0">🖥️ Ujian Berbasis Komputer (CBT): {{ $mapel->nama_mapel }}</h4>
    </div>
    <a href="{{ route('guru.kelas.show', $mapel->id) }}" class="btn btn-sm btn-outline-secondary">
        ← Kembali ke Kelas
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2 small">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
@endif

{{-- Form Buat Jadwal Ujian --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">➕ Buat Jadwal Ujian Baru</div>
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
                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="acak_soal" id="acakSoal" {{ old('acak_soal', true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="acakSoal">Acak urutan soal per siswa</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tampilkan_nilai" id="tampilNilai" {{ old('tampilkan_nilai', true) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="tampilNilai">Tampilkan skor PG setelah selesai</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3">
                        Simpan & Lanjut Isi Soal →
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Ujian --}}
@forelse($ujians as $u)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    @if($u->is_active)
                        <span class="badge bg-success">🟢 Aktif / Terbit</span>
                    @else
                        <span class="badge bg-secondary">📝 Draft (Belum Tampil di Siswa)</span>
                    @endif
                    <span class="badge bg-light text-dark border">⏱️ {{ $u->durasi_menit }} Menit</span>
                    <span class="badge bg-light text-dark border">📋 {{ $u->jumlah_soal }} Soal</span>
                    <span class="badge bg-info text-dark">✅ {{ $u->jumlah_peserta_selesai }} Siswa Selesai</span>
                </div>
                <h5 class="fw-bold mb-1">{{ $u->judul }}</h5>
                @if($u->deskripsi)
                    <p class="small text-muted mb-1">{{ $u->deskripsi }}</p>
                @endif
                <div class="small text-muted">
                    Jadwal Akses: <strong>{{ \Carbon\Carbon::parse($u->waktu_mulai)->format('d M Y, H:i') }}</strong> s/d
                    <strong>{{ \Carbon\Carbon::parse($u->waktu_selesai)->format('d M Y, H:i') }} WIB</strong>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('guru.ujian.soal', $u->id) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                    📝 Kelola Soal ({{ $u->jumlah_soal }})
                </a>

                <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-semibold"
                        data-bs-toggle="modal" data-bs-target="#editUjian{{ $u->id }}">
                    ✏️ Edit
                </button>

                <form action="{{ route('guru.ujian.toggle_aktif', $u->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-outline-secondary' : 'btn-success' }} fw-semibold">
                        {{ $u->is_active ? '⏸️ Tarik ke Draft' : '🚀 Terbitkan Ujian' }}
                    </button>
                </form>

                <form action="{{ route('guru.ujian.destroy', $u->id) }}" method="POST"
                      onsubmit="return confirm('Hapus jadwal ujian ini beserta seluruh soal dan hasil siswa?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Ujian">🗑️</button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
<div class="alert alert-light border text-center text-muted py-4">
    Belum ada jadwal ujian CBT untuk mata pelajaran ini.
</div>
@endforelse

{{-- Modal Edit Jadwal Ujian --}}
@foreach($ujians as $u)
<div class="modal fade" id="editUjian{{ $u->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('guru.ujian.update', $u->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">✏️ Edit Jadwal & Pengaturan Ujian</h6>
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
                <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection