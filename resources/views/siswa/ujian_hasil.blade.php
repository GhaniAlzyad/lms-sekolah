@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm text-center p-4">
            <div class="mb-2">
                <span class="badge bg-success px-3 py-2">✅ Ujian Telah Dikumpulkan</span>
            </div>
            <h4 class="fw-bold mb-1">{{ $ujian->judul }}</h4>
            <p class="text-muted small mb-4">{{ $ujian->unit }} • {{ $ujian->nama_kelas }} • {{ $ujian->nama_mapel }}</p>

            <div class="row g-2 mb-4">
                <div class="col-4">
                    <div class="bg-light rounded p-3 border">
                        <div class="small text-muted">Soal Dijawab</div>
                        <div class="fw-bold fs-5">{{ $jumlahDijawab }} / {{ $jumlahSoal }}</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-light rounded p-3 border">
                        <div class="small text-muted">Waktu Selesai</div>
                        <div class="fw-bold fs-6">{{ \Carbon\Carbon::parse($sesi->selesai_pada)->format('H:i') }} WIB</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="bg-light rounded p-3 border">
                        <div class="small text-muted">Peringatan Tab</div>
                        <div class="fw-bold fs-5 {{ $sesi->pelanggaran_tab > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $sesi->pelanggaran_tab }}x
                        </div>
                    </div>
                </div>
            </div>

            @if($ujian->tampilkan_nilai)
                <div class="bg-primary-subtle border border-primary rounded p-4 mb-4">
                    <div class="small text-primary fw-semibold mb-1">
                        {{ $jumlahEsai > 0 ? 'Skor Sementara (Pilihan Ganda)' : 'Nilai Akhir Ujian' }}
                    </div>
                    <div class="display-4 fw-bold text-primary">{{ number_format($sesi->nilai_akhir ?? $sesi->nilai_pg, 1) }}</div>
                    @if($jumlahEsai > 0 && is_null($sesi->nilai_akhir))
                        <div class="small text-muted mt-1">
                            Nilai akhir akan muncul setelah guru memeriksa jawaban esai ({{ $jumlahEsai }} soal).
                        </div>
                    @endif
                </div>
            @else
                <div class="alert alert-light border small text-muted mb-4">
                    Hasil nilai ujian ini disembunyikan sementara oleh guru pengampu.
                </div>
            @endif

            <div>
                <a href="{{ route('siswa.kelas.show', $ujian->mapel_id) }}" class="btn btn-outline-primary px-4">
                    ← Kembali ke Halaman Kelas
                </a>
            </div>
        </div>
    </div>
</div>
@endsection