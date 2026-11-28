W@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <span class="badge bg-info text-dark mb-1">{{ $ujian->unit }} • {{ $ujian->nama_kelas }} • {{ $ujian->nama_mapel }}</span>
        <h4 class="fw-bold mb-0">📝 Bank Soal: {{ $ujian->judul }}</h4>
        <div class="small text-muted">
            Status: <strong>{{ $ujian->is_active ? 'Aktif / Terbit' : 'Draft' }}</strong> •
            Total Soal: <strong>{{ $soals->count() }} butir</strong> •
            Total Bobot: <strong>{{ $soals->sum('bobot') }} poin</strong>
        </div>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('guru.ujian.toggle_aktif', $ujian->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm {{ $ujian->is_active ? 'btn-outline-warning text-dark' : 'btn-success' }} fw-semibold">
                {{ $ujian->is_active ? '⏸️ Tarik ke Draft' : '🚀 Terbitkan Ujian' }}
            </button>
        </form>
        <a href="{{ route('guru.ujian.index', $ujian->mapel_id) }}" class="btn btn-sm btn-outline-secondary">
            ← Daftar Ujian
        </a>
    </div>
</div>

{{-- Form Tambah Butir Soal --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">➕ Tambah Butir Soal Baru</div>
    <div class="card-body">
        <form action="{{ route('guru.ujian.soal.store', $ujian->id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tipe Soal</label>
                    <select name="tipe_soal" id="tipeSoalSelect" class="form-select form-select-sm" onchange="toggleOpsiPG()">
                        <option value="pg" selected>Pilihan Ganda (Otomatis Koreksi)</option>
                        <option value="esai">Esai / Uraian (Koreksi Manual)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Bobot Poin</label>
                    <input type="number" name="bobot" class="form-control form-control-sm" value="1" min="1" max="100" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Link Gambar Soal (Opsional)</label>
                    <input type="text" name="gambar" class="form-control form-control-sm" placeholder="https://... (URL gambar jika ada)">
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold">Pertanyaan / Butir Soal <span class="text-danger">*</span></label>
                    <textarea name="pertanyaan" rows="3" class="form-control form-control-sm" placeholder="Tulis pertanyaan di sini..." required></textarea>
                </div>

                {{-- Area Opsi Pilihan Ganda --}}
                <div id="areaOpsiPG" class="col-12">
                    <div class="row g-2 bg-light p-3 rounded border">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Opsi A <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_a" class="form-control form-control-sm" placeholder="Jawaban A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Opsi B <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_b" class="form-control form-control-sm" placeholder="Jawaban B">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Opsi C</label>
                            <input type="text" name="opsi_c" class="form-control form-control-sm" placeholder="Jawaban C">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Opsi D</label>
                            <input type="text" name="opsi_d" class="form-control form-control-sm" placeholder="Jawaban D">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Opsi E (Opsional untuk SMP/MTs)</label>
                            <input type="text" name="opsi_e" class="form-control form-control-sm" placeholder="Jawaban E">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1 text-success">Kunci Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="kunci_jawaban" class="form-select form-select-sm border-success">
                                <option value="">-- Pilih Kunci --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold px-4">
                        💾 Simpan Soal
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Daftar Soal Tersimpan --}}
@forelse($soals as $index => $s)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div>
                <span class="badge bg-dark me-1">No. {{ $index + 1 }}</span>
                <span class="badge {{ $s->tipe_soal === 'pg' ? 'bg-info text-dark' : 'bg-warning text-dark' }}">
                    {{ $s->tipe_soal === 'pg' ? 'Pilihan Ganda' : 'Esai' }}
                </span>
                <span class="badge bg-light text-dark border">Bobot: {{ $s->bobot }}</span>
            </div>
            <form action="{{ route('guru.ujian.soal.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus soal nomor {{ $index + 1 }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">🗑️ Hapus</button>
            </form>
        </div>

        <div class="mb-2 text-dark" style="white-space: pre-line;">{{ $s->pertanyaan }}</div>

        @if($s->gambar && preg_match('~^https?://~i', $s->gambar))
            <div class="mb-2">
                <img src="{{ $s->gambar }}" alt="Gambar Soal" class="img-fluid rounded border" style="max-height: 220px;">
            </div>
        @endif

        @if($s->tipe_soal === 'pg')
            <div class="small mt-2">
                @foreach(['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d, 'E' => $s->opsi_e] as $huruf => $teksOpsi)
                    @if(!is_null($teksOpsi) && $teksOpsi !== '')
                        <div class="py-1 px-2 rounded mb-1 {{ $s->kunci_jawaban === $huruf ? 'bg-success-subtle text-success fw-bold border border-success' : 'bg-light' }}">
                            {{ $huruf }}. {{ $teksOpsi }} {{ $s->kunci_jawaban === $huruf ? '✅ (Kunci)' : '' }}
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
@empty
<div class="alert alert-light border text-center text-muted py-4">
    Belum ada soal pada ujian ini. Silakan tambah butir soal di form atas.
</div>
@endforelse

<script>
function toggleOpsiPG() {
    const tipe = document.getElementById('tipeSoalSelect').value;
    document.getElementById('areaOpsiPG').style.display = (tipe === 'pg') ? 'block' : 'none';
}
</script>
@endsection
