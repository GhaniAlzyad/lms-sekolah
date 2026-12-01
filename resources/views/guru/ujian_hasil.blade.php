@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
    <div>
        <span class="badge bg-success-subtle text-success mb-1">
            {{ $ujian->unit }} • {{ $ujian->nama_kelas }} • {{ $ujian->nama_mapel }}
        </span>
        <h4 class="fw-bold mb-0"><i class="bi bi-bar-chart-line-fill text-success me-1"></i> Hasil Ujian CBT: {{ $ujian->judul }}</h4>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('guru.ujian.export', $ujian->id) }}" class="btn btn-sm btn-success fw-semibold">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
        </a>
        <a href="{{ route('guru.ujian.index', $ujian->mapel_id) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Ujian
        </a>
    </div>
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

@php
    $selesaiList = $siswas->where('status', 'selesai')->map(function ($item) {
        $item->nilai_tampil = $item->nilai_akhir ?? $item->nilai_pg ?? $item->nilai ?? 0;
        return $item;
    });
    $rataRata = $selesaiList->count() > 0 ? round($selesaiList->avg('nilai_tampil'), 1) : 0;
    $tertinggi = $selesaiList->count() > 0 ? $selesaiList->max('nilai_tampil') : 0;
@endphp

{{-- Ringkasan Statistik Ujian --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Total Peserta Kelas</div>
                <h4 class="fw-bold text-dark mb-0">{{ $siswas->count() }} <span class="fs-6 fw-normal text-muted">Siswa</span></h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Sudah Selesai</div>
                <h4 class="fw-bold text-success mb-0">{{ $selesaiList->count() }} <span class="fs-6 fw-normal text-muted">Siswa</span></h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Rata-Rata Nilai</div>
                <h4 class="fw-bold text-primary mb-0">{{ $rataRata }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="small text-muted fw-semibold">Nilai Tertinggi</div>
                <h4 class="fw-bold text-warning-emphasis mb-0">{{ $tertinggi }}</h4>
            </div>
        </div>
    </div>
</div>

@if($adaEsai)
<div class="alert alert-info py-2 small shadow-sm mb-3">
    <i class="bi bi-info-circle-fill me-1"></i>
    Ujian ini memiliki <strong>soal Esai</strong>. Klik tombol <strong>Koreksi</strong> pada siswa yang telah selesai untuk memberikan skor esai secara manual.
</div>
@endif

{{-- Tabel Hasil Siswa --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-people-fill text-success me-1"></i> Rekap Pengerjaan & Nilai Siswa
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th width="45">No</th>
                    <th>NISN</th>
                    <th>Nama Siswa</th>
                    <th>Status</th>
                    <th>Waktu Selesai</th>
                    <th class="text-center">Pelanggaran</th>
                    <th class="text-center">Nilai Akhir</th>
                    <th class="text-end" width="210">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($siswas as $idx => $s)
                @php
                    $waktuSelesai = $s->selesai_pada ?? $s->waktu_selesai ?? $s->updated_at ?? null;
                    $pelanggaran = $s->pelanggaran_tab ?? $s->jumlah_pelanggaran ?? 0;
                    $nilaiAkhir = $s->nilai_akhir ?? $s->nilai ?? null;
                    $nilaiPg = $s->nilai_pg ?? 0;
                    $nilaiTampil = $nilaiAkhir ?? $nilaiPg;
                    $perluKoreksi = ($s->status === 'selesai' && $adaEsai && $nilaiAkhir === null);
                @endphp
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="text-muted">{{ $s->nomor_induk ?? '-' }}</td>
                    <td class="fw-bold text-dark">{{ $s->nama_siswa }}</td>
                    <td>
                        @if($s->status === 'selesai')
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Selesai</span>
                        @elseif($s->status === 'mengerjakan')
                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i> Sedang Ujian</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary">Belum Mengerjakan</span>
                        @endif
                    </td>
                    <td class="text-muted">
                        {{ ($s->status === 'selesai' && $waktuSelesai) ? \Carbon\Carbon::parse($waktuSelesai)->format('d M Y, H:i') : '-' }}
                    </td>
                    <td class="text-center">
                        @if($pelanggaran > 0)
                            <span class="badge bg-danger">{{ $pelanggaran }}x</span>
                        @else
                            <span class="text-muted">0</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($s->status === 'selesai')
                            @if($perluKoreksi)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" title="Skor PG sementara: {{ $nilaiPg }}">
                                    <i class="bi bi-pencil-fill me-1"></i> Perlu Koreksi (PG: {{ $nilaiPg }})
                                </span>
                            @else
                                <span class="fw-bold fs-6 {{ $nilaiTampil >= 75 ? 'text-success' : 'text-danger' }}">
                                    {{ $nilaiTampil }}
                                </span>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($s->sesi_id)
                            <button type="button" class="btn btn-sm {{ $perluKoreksi ? 'btn-warning text-dark' : 'btn-outline-primary' }} fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#koreksiModal{{ $s->sesi_id }}">
                                <i class="bi bi-pencil-square me-1"></i> {{ $adaEsai ? 'Koreksi' : 'Detail' }}
                            </button>

                            <form action="{{ route('guru.ujian.reset_sesi', $s->sesi_id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Reset sesi ujian {{ $s->nama_siswa }}? Seluruh jawaban dan nilainya akan dihapus agar siswa bisa mengulang ujian.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Reset Sesi Ujian">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </button>
                            </form>
                        @else
                            <span class="text-muted fst-italic">Menunggu peserta</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">Belum ada siswa di kelas ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Detail Jawaban & Koreksi Esai Manual per Siswa --}}
@foreach($siswas as $s)
    @if($s->sesi_id)
    @php
        $jawabanSiswa = ($jawabansBySesi->get($s->sesi_id) ?? collect())->keyBy('ujian_soal_id');
        $nilaiModal = $s->nilai_akhir ?? $s->nilai_pg ?? $s->nilai ?? 0;
    @endphp
    <div class="modal fade" id="koreksiModal{{ $s->sesi_id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form action="{{ route('guru.ujian.koreksi_esai', $s->sesi_id) }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header py-2 bg-light">
                    <div>
                        <h6 class="modal-title fw-bold mb-0">Lembar Jawaban: {{ $s->nama_siswa }}</h6>
                        <small class="text-muted">
                            Nilai Saat Ini: <strong>{{ $nilaiModal }}</strong>
                            @if($adaEsai && $s->nilai_akhir === null)
                                <span class="text-warning-emphasis">(Skor PG sementara, belum dikoreksi esai)</span>
                            @endif
                            • Total Bobot Soal: {{ $totalBobot }}
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @foreach($soals as $no => $soal)
                        @php
                            $jwb = $jawabanSiswa->get($soal->id);
                            $isiJawabanPg = $jwb ? ($jwb->jawaban_pg ?? $jwb->jawaban ?? null) : null;
                            $isiJawabanEsai = $jwb ? ($jwb->jawaban_esai ?? $jwb->jawaban ?? null) : null;
                            $skorSaatIni = $jwb ? ($jwb->skor_esai ?? $jwb->skor ?? 0) : 0;
                        @endphp
                        <div class="border rounded p-3 mb-3 {{ $soal->tipe_soal === 'esai' ? 'bg-warning-subtle border-warning' : 'bg-white' }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark">No. {{ $no + 1 }} • {{ $soal->tipe_soal === 'pg' ? 'Pilihan Ganda' : 'Esai' }}</span>
                                <span class="badge bg-light text-dark border">Bobot Maks: {{ $soal->bobot }}</span>
                            </div>

                            <div class="fw-semibold text-dark mb-2" style="white-space: pre-line;">{{ $soal->pertanyaan }}</div>

                            @if($soal->tipe_soal === 'pg')
                                @php
                                    $isBenar = $isiJawabanPg && strtoupper($isiJawabanPg) === strtoupper($soal->kunci_jawaban);
                                @endphp
                                <div class="small">
                                    Jawaban Siswa:
                                    <strong class="{{ $isBenar ? 'text-success' : 'text-danger' }}">
                                        {{ $isiJawabanPg ?: 'Tidak Dijawab' }}
                                    </strong>
                                    • Kunci: <strong class="text-success">{{ $soal->kunci_jawaban }}</strong>
                                    @if($isBenar)
                                        <span class="badge bg-success ms-1">Benar (+{{ $soal->bobot }})</span>
                                    @else
                                        <span class="badge bg-danger ms-1">Salah (0)</span>
                                    @endif
                                </div>
                            @else
                                <div class="mb-2">
                                    <div class="small text-muted fw-semibold mb-1">Jawaban Esai Siswa:</div>
                                    <div class="p-2 bg-white border rounded small" style="white-space: pre-line; min-height: 55px;">
                                        {{ $isiJawabanEsai ?: '(Siswa tidak mengisi jawaban esai)' }}
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <label class="small fw-bold text-dark mb-0">Beri Skor Esai (0 – {{ $soal->bobot }}):</label>
                                    <input type="number"
                                           name="skor_esai[{{ $soal->id }}]"
                                           class="form-control form-control-sm"
                                           style="width: 110px;"
                                           step="0.5"
                                           min="0"
                                           max="{{ $soal->bobot }}"
                                           value="{{ $skorSaatIni }}"
                                           required>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    @if($adaEsai)
                        <button type="submit" class="btn btn-sm btn-success fw-semibold px-3">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Skor Esai & Hitung Ulang Nilai
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
    @endif
@endforeach
@endsection