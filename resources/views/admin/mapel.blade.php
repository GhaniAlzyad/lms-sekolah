@extends('layouts.app')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="bi bi-diagram-3-fill text-success me-1"></i> Plotting Mata Pelajaran</h4>
        <div class="text-muted small">Masukkan nama pelajaran, pilih guru pengampu, lalu centang kelas tujuan sekaligus.</div>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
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

{{-- Form Plotting Cepat Multi-Kelas --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold text-success">
        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Plotting Mata Pelajaran
    </div>
    <div class="card-body">
        <form action="{{ route('admin.mapel.store') }}" method="POST">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                    <input type="text" name="nama_mapel" class="form-control form-control-sm"
                           value="{{ old('nama_mapel') }}"
                           placeholder="Contoh: Matematika / Informatika / Bahasa Arab" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Guru Pengampu <span class="text-danger">*</span></label>
                    <select name="guru_id" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Guru Pengampu --</option>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->name }} {{ $g->nomor_induk ? '(' . $g->nomor_induk . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Pilihan Multi-Kelas per Jenjang --}}
            <div class="mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <label class="form-label small fw-semibold mb-0">
                        Pilih Kelas Tujuan <span class="text-danger">*</span>
                        <span class="text-muted fw-normal">(Bisa centang lebih dari satu kelas)</span>
                    </label>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 0.75rem;" onclick="toggleUnit('MTs', true)">
                            Centang Semua MTs
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm py-0 px-2" style="font-size: 0.75rem;" onclick="toggleUnit('MA', true)">
                            Centang Semua MA
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.75rem;" onclick="resetKelas()">
                            Reset
                        </button>
                    </div>
                </div>

                @php
                    $groupedKelas = $kelasList->groupBy('unit');
                    $oldKelas = old('kelas_ids', []);
                @endphp

                <div class="row g-3">
                    @forelse($groupedKelas as $unitName => $items)
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-light h-100">
                                <div class="fw-bold small mb-2 {{ $unitName === 'MTs' ? 'text-primary' : 'text-success' }}">
                                    <i class="bi bi-building me-1"></i> Jenjang {{ $unitName }}
                                </div>
                                <div class="row g-2">
                                    @foreach($items as $k)
                                        <div class="col-6 col-sm-4">
                                            <div class="form-check bg-white border rounded px-2 py-1 m-0">
                                                <input class="form-check-input ms-0 me-1 kelas-checkbox"
                                                       type="checkbox"
                                                       name="kelas_ids[]"
                                                       value="{{ $k->id }}"
                                                       data-unit="{{ $unitName }}"
                                                       id="kelasCheck{{ $k->id }}"
                                                       {{ in_array($k->id, $oldKelas) ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="kelasCheck{{ $k->id }}" style="cursor: pointer;">
                                                    {{ $k->nama_kelas }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning small mb-0">
                                Belum ada data kelas. Silakan buat data kelas terlebih dahulu.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="text-end pt-2 border-top">
                <button type="submit" class="btn btn-sm btn-success fw-semibold px-4">
                    <i class="bi bi-save2 me-1"></i> Simpan Plotting ke Kelas Terpilih
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Plotting Aktif --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-table me-1 text-success"></i> Daftar Plotting Mata Pelajaran ({{ $mapels->count() }})</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>Mata Pelajaran</th>
                    <th>Unit & Kelas</th>
                    <th>Guru Pengampu</th>
                    <th width="130" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapels as $idx => $m)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="fw-bold text-dark">{{ $m->nama_mapel }}</td>
                    <td>
                        <span class="badge {{ $m->unit === 'MTs' ? 'bg-primary' : 'bg-info text-dark' }}">
                            {{ $m->unit }} • {{ $m->nama_kelas }}
                        </span>
                    </td>
                    <td>{{ $m->nama_guru }}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-warning text-dark"
                                data-bs-toggle="modal" data-bs-target="#editMapel{{ $m->id }}" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <form action="{{ route('admin.mapel.destroy', $m->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus plotting {{ $m->nama_mapel }} di kelas {{ $m->nama_kelas }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada mata pelajaran yang di-plotting.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Edit per Baris Mapel --}}
@foreach($mapels as $m)
<div class="modal fade" id="editMapel{{ $m->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.mapel.update', $m->id) }}" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-bold">Edit Plotting Mata Pelajaran</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" class="form-control form-control-sm" value="{{ $m->nama_mapel }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kelas</label>
                    <select name="kelas_id" class="form-select form-select-sm" required>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ $m->kelas_id == $k->id ? 'selected' : '' }}>
                                {{ $k->unit }} • {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Guru Pengampu</label>
                    <select name="guru_id" class="form-select form-select-sm" required>
                        @foreach($gurus as $g)
                            <option value="{{ $g->id }}" {{ $m->guru_id == $g->id ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-success fw-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
function toggleUnit(unit, status) {
    document.querySelectorAll('.kelas-checkbox[data-unit="' + unit + '"]').forEach(cb => {
        cb.checked = status;
    });
}
function resetKelas() {
    document.querySelectorAll('.kelas-checkbox').forEach(cb => {
        cb.checked = false;
    });
}
</script>
@endsection