@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-white p-3 rounded shadow-sm border mb-3 sticky-top" style="top: 10px; z-index: 1020;">
    <div>
        <div class="small text-muted">{{ $ujian->unit }} • {{ $ujian->nama_kelas }} • {{ $ujian->nama_mapel }}</div>
        <h5 class="fw-bold mb-0">{{ $ujian->judul }}</h5>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span id="statusSimpan" class="badge bg-light text-success border">☁️ Tersimpan</span>
        <div class="bg-danger text-white px-3 py-1 rounded fw-bold fs-5 font-monospace" id="timerBox">
            --:--:--
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Kolom Kiri: Area Soal Aktif --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                <span class="fw-bold text-primary" id="labelNomorSoal">Soal No. 1</span>
                <span class="badge bg-light text-dark border" id="labelBobotSoal">Bobot: 1</span>
            </div>
            <div class="card-body">
                @foreach($soals as $index => $s)
                    @php
                        $jwb = $jawabanTersimpan->get($s->id);
                        $pgSaved = $jwb ? $jwb->jawaban_pg : '';
                        $esaiSaved = $jwb ? $jwb->jawaban_esai : '';
                    @endphp
                    <div class="soal-item" id="soal-container-{{ $index }}" data-index="{{ $index }}" data-soal-id="{{ $s->id }}" data-bobot="{{ $s->bobot }}" style="{{ $index === 0 ? '' : 'display:none;' }}">
                        <div class="fs-6 text-dark mb-3" style="white-space: pre-line;">{{ $s->pertanyaan }}</div>

                        @if($s->gambar && preg_match('~^https?://~i', $s->gambar))
                            <div class="mb-3">
                                <img src="{{ $s->gambar }}" alt="Gambar Soal" class="img-fluid rounded border" style="max-height: 280px;">
                            </div>
                        @endif

                        @if($s->tipe_soal === 'pg')
                            <div class="d-flex flex-column gap-2">
                                @foreach(['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d, 'E' => $s->opsi_e] as $huruf => $teksOpsi)
                                    @if(!is_null($teksOpsi) && $teksOpsi !== '')
                                        <label class="border rounded p-2 px-3 d-flex align-items-start gap-2 opsi-label-{{ $index }} {{ $pgSaved === $huruf ? 'bg-primary-subtle border-primary fw-semibold' : 'bg-light' }}" style="cursor: pointer;">
                                            <input type="radio" name="jawaban_pg_{{ $s->id }}" value="{{ $huruf }}"
                                                   class="form-check-input mt-1"
                                                   {{ $pgSaved === $huruf ? 'checked' : '' }}
                                                   onchange="pilihPG({{ $index }}, {{ $s->id }}, '{{ $huruf }}', this)">
                                            <span><strong>{{ $huruf }}.</strong> {{ $teksOpsi }}</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <div>
                                <label class="form-label small fw-semibold text-muted">Jawaban Uraian / Esai:</label>
                                <textarea class="form-control" rows="5" placeholder="Ketik jawabanmu di sini..."
                                          oninput="ketikEsai({{ $index }}, {{ $s->id }}, this.value)">{{ $esaiSaved }}</textarea>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3" id="btnPrev" onclick="gantiSoal(currentIndex - 1)" disabled>
                        ← Sebelumnya
                    </button>
                    <button type="button" class="btn btn-sm btn-primary px-3 fw-semibold" id="btnNext" onclick="gantiSoal(currentIndex + 1)">
                        Selanjutnya →
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Navigasi Nomor & Tombol Selesai --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">Navigasi Nomor Soal</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($soals as $index => $s)
                        @php
                            $jwb = $jawabanTersimpan->get($s->id);
                            $terjawab = $jwb && (!empty($jwb->jawaban_pg) || !empty($jwb->jawaban_esai));
                        @endphp
                        <button type="button"
                                id="nav-btn-{{ $index }}"
                                data-terjawab="{{ $terjawab ? '1' : '0' }}"
                                onclick="gantiSoal({{ $index }})"
                                class="btn btn-sm fw-bold {{ $index === 0 ? 'btn-primary' : ($terjawab ? 'btn-success' : 'btn-outline-secondary') }}"
                                style="width: 40px; height: 40px;">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>

                <div class="small text-muted mb-3">
                    <span class="badge bg-primary me-1">&nbsp;</span> Aktif
                    <span class="badge bg-success ms-2 me-1">&nbsp;</span> Sudah Dijawab
                    <span class="badge bg-secondary ms-2 me-1">&nbsp;</span> Belum
                </div>

                <form id="formSelesaiUjian" action="{{ route('siswa.ujian.selesai', $ujian->id) }}" method="POST"
                      onsubmit="return konfirmasiSelesai()">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 fw-bold py-2">
                        🏁 Selesai & Kumpulkan Ujian
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const totalSoal = {{ $soals->count() }};
let currentIndex = 0;
let sisaDetik = {{ $sisaDetik }};
let ujianSelesai = false;
let esaiTimers = {};

function gantiSoal(idx) {
    if (idx < 0 || idx >= totalSoal) return;

    document.getElementById('soal-container-' + currentIndex).style.display = 'none';
    updateNavColor(currentIndex, false);

    currentIndex = idx;
    const activeEl = document.getElementById('soal-container-' + currentIndex);
    activeEl.style.display = 'block';
    updateNavColor(currentIndex, true);

    document.getElementById('labelNomorSoal').innerText = 'Soal No. ' + (currentIndex + 1) + ' dari ' + totalSoal;
    document.getElementById('labelBobotSoal').innerText = 'Bobot: ' + activeEl.dataset.bobot;
    document.getElementById('btnPrev').disabled = (currentIndex === 0);
    document.getElementById('btnNext').style.display = (currentIndex === totalSoal - 1) ? 'none' : 'inline-block';
}

function updateNavColor(idx, isActive) {
    const btn = document.getElementById('nav-btn-' + idx);
    btn.classList.remove('btn-primary', 'btn-success', 'btn-outline-secondary');
    if (isActive) {
        btn.classList.add('btn-primary');
    } else if (btn.dataset.terjawab === '1') {
        btn.classList.add('btn-success');
    } else {
        btn.classList.add('btn-outline-secondary');
    }
}

function pilihPG(idx, soalId, huruf, radioEl) {
    document.querySelectorAll('.opsi-label-' + idx).forEach(el => {
        el.classList.remove('bg-primary-subtle', 'border-primary', 'fw-semibold');
        el.classList.add('bg-light');
    });
    radioEl.closest('label').classList.remove('bg-light');
    radioEl.closest('label').classList.add('bg-primary-subtle', 'border-primary', 'fw-semibold');

    document.getElementById('nav-btn-' + idx).dataset.terjawab = '1';
    kirimKeServer(soalId, huruf, null);
}

function ketikEsai(idx, soalId, teks) {
    document.getElementById('nav-btn-' + idx).dataset.terjawab = teks.trim().length > 0 ? '1' : '0';
    clearTimeout(esaiTimers[soalId]);
    esaiTimers[soalId] = setTimeout(() => {
        kirimKeServer(soalId, null, teks);
    }, 900);
}

function kirimKeServer(soalId, jawabanPg, jawabanEsai) {
    const badge = document.getElementById('statusSimpan');
    badge.className = 'badge bg-warning text-dark';
    badge.innerText = '⏳ Menyimpan...';

    fetch("{{ route('siswa.ujian.simpan_jawaban', $ujian->id) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            soal_id: soalId,
            jawaban_pg: jawabanPg,
            jawaban_esai: jawabanEsai
        })
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal');
        badge.className = 'badge bg-light text-success border';
        badge.innerText = '☁️ Tersimpan';
    })
    .catch(() => {
        badge.className = 'badge bg-danger text-white';
        badge.innerText = '⚠️ Offline (Cek Koneksi)';
    });
}

// Timer Hitung Mundur
const timerInterval = setInterval(() => {
    if (sisaDetik <= 0) {
        clearInterval(timerInterval);
        ujianSelesai = true;
        document.getElementById('formSelesaiUjian').submit();
        return;
    }
    sisaDetik--;
    const jam = String(Math.floor(sisaDetik / 3600)).padStart(2, '0');
    const menit = String(Math.floor((sisaDetik % 3600) / 60)).padStart(2, '0');
    const detik = String(sisaDetik % 60).padStart(2, '0');
    document.getElementById('timerBox').innerText = `${jam}:${menit}:${detik}`;
}, 1000);

// Deteksi Pindah Tab / Keluar Aplikasi
document.addEventListener('visibilitychange', () => {
    if (document.hidden && !ujianSelesai) {
        fetch("{{ route('siswa.ujian.pelanggaran', $ujian->id) }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });
        alert('⚠️ PERINGATAN: Kamu terdeteksi meninggalkan halaman ujian! Aktivitas ini tercatat untuk pengawas/guru.');
    }
});

function konfirmasiSelesai() {
    let belum = 0;
    for (let i = 0; i < totalSoal; i++) {
        if (document.getElementById('nav-btn-' + i).dataset.terjawab !== '1') belum++;
    }
    const pesan = belum > 0
        ? `Masih ada ${belum} soal yang belum dijawab.\n\nYakin ingin mengakhiri dan mengumpulkan ujian sekarang?`
        : 'Semua soal sudah dijawab. Yakin ingin mengumpulkan ujian sekarang?';

    if (confirm(pesan)) {
        ujianSelesai = true;
        return true;
    }
    return false;
}
</script>
@endsection