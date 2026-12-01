<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GuruUjianController extends Controller
{
    // Helper internal mengambil siswa di kelas tertentu secara dinamis
    private function getSiswaByKelas($kelasId)
    {
        $schema = DB::getSchemaBuilder();

        if ($schema->hasColumn('users', 'kelas_id')) {
            return DB::table('users')
                ->where('role', 'siswa')
                ->where('kelas_id', $kelasId);
        }

        $pivotTables = ['siswa_kelas', 'kelas_siswa', 'siswas', 'anggota_kelas'];
        foreach ($pivotTables as $table) {
            if ($schema->hasTable($table) && $schema->hasColumn($table, 'kelas_id')) {
                $userFk = $schema->hasColumn($table, 'siswa_id') ? 'siswa_id' : 'user_id';
                return DB::table('users')
                    ->join($table, 'users.id', '=', "{$table}.{$userFk}")
                    ->where('users.role', 'siswa')
                    ->where("{$table}.kelas_id", $kelasId);
            }
        }

        return DB::table('users')->where('role', 'siswa');
    }

    // 1. Daftar Ujian per Mata Pelajaran
    public function index($mapelId)
    {
        $mapel = DB::table('mapels')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->where('mapels.id', $mapelId)
            ->where('mapels.guru_id', Auth::id())
            ->select('mapels.*', 'units.singkatan as unit', 'kelas.nama_kelas')
            ->first();

        if (!$mapel) abort(403);

        $ujians = DB::table('ujians')
            ->where('mapel_id', $mapelId)
            ->select(
                'ujians.*',
                DB::raw('(SELECT COUNT(*) FROM ujian_soals WHERE ujian_soals.ujian_id = ujians.id) as jumlah_soal'),
                DB::raw('(SELECT COUNT(*) FROM ujian_sesis WHERE ujian_sesis.ujian_id = ujians.id AND ujian_sesis.status = "selesai") as jumlah_peserta_selesai')
            )
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.ujian_index', compact('mapel', 'ujians'));
    }

    // 2. Simpan Jadwal Ujian Baru
    public function store(Request $request, $mapelId)
    {
        $mapel = DB::table('mapels')->where('id', $mapelId)->where('guru_id', Auth::id())->first();
        if (!$mapel) abort(403);

        $request->validate([
            'judul'         => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'waktu_mulai'   => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'durasi_menit'  => 'required|integer|min:1|max:300',
        ], [
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir daripada waktu mulai.',
        ]);

        try {
            $now = Carbon::now('Asia/Jakarta')->toDateTimeString();

            $ujianId = DB::table('ujians')->insertGetId([
                'mapel_id'        => $mapelId,
                'judul'           => $request->judul,
                'deskripsi'       => $request->deskripsi,
                'waktu_mulai'     => Carbon::parse($request->waktu_mulai, 'Asia/Jakarta')->toDateTimeString(),
                'waktu_selesai'   => Carbon::parse($request->waktu_selesai, 'Asia/Jakarta')->toDateTimeString(),
                'durasi_menit'    => $request->durasi_menit,
                'acak_soal'       => $request->has('acak_soal'),
                'tampilkan_nilai' => $request->has('tampilkan_nilai'),
                'is_active'       => false,
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);

            return redirect()->route('guru.ujian.soal', $ujianId)
                ->with('success', 'Jadwal ujian berhasil dibuat. Silakan tambahkan butir soal.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan ujian: ' . $e->getMessage());
        }
    }

    // 2b. Perbarui Pengaturan & Jadwal Ujian
    public function update(Request $request, $ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.id')
            ->first();

        if (!$ujian) abort(403);

        $request->validate([
            'judul'         => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'waktu_mulai'   => 'required|date',
            'waktu_selesai' => 'required|date|after:waktu_mulai',
            'durasi_menit'  => 'required|integer|min:1|max:300',
        ], [
            'waktu_selesai.after' => 'Waktu selesai harus lebih akhir daripada waktu mulai.',
        ]);

        DB::table('ujians')->where('id', $ujianId)->update([
            'judul'           => $request->judul,
            'deskripsi'       => $request->deskripsi,
            'waktu_mulai'     => Carbon::parse($request->waktu_mulai, 'Asia/Jakarta')->toDateTimeString(),
            'waktu_selesai'   => Carbon::parse($request->waktu_selesai, 'Asia/Jakarta')->toDateTimeString(),
            'durasi_menit'    => $request->durasi_menit,
            'acak_soal'       => $request->has('acak_soal'),
            'tampilkan_nilai' => $request->has('tampilkan_nilai'),
            'updated_at'      => Carbon::now('Asia/Jakarta')->toDateTimeString(),
        ]);

        return back()->with('success', 'Jadwal dan pengaturan ujian berhasil diperbarui.');
    }

    // 3. Toggle Status Publikasi Ujian (Draft <-> Aktif)
    public function toggleAktif($ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.*')
            ->first();

        if (!$ujian) abort(403);

        $jumlahSoal = DB::table('ujian_soals')->where('ujian_id', $ujianId)->count();
        if (!$ujian->is_active && $jumlahSoal === 0) {
            return back()->with('error', 'Tidak dapat menerbitkan ujian karena belum ada soal sama sekali.');
        }

        DB::table('ujians')->where('id', $ujianId)->update([
            'is_active'  => !$ujian->is_active,
            'updated_at' => Carbon::now('Asia/Jakarta')->toDateTimeString(),
        ]);

        $statusText = !$ujian->is_active ? 'diterbitkan (Aktif)' : 'dikembalikan ke Draft';
        return back()->with('success', "Status ujian berhasil {$statusText}.");
    }

    // 4. Halaman Kelola Bank Soal Ujian
    public function kelolaSoal($ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.*', 'mapels.nama_mapel', 'units.singkatan as unit', 'kelas.nama_kelas')
            ->first();

        if (!$ujian) abort(403);

        $soals = DB::table('ujian_soals')
            ->where('ujian_id', $ujianId)
            ->orderBy('id', 'asc')
            ->get();

        return view('guru.ujian_soal', compact('ujian', 'soals'));
    }

    // 5. Tambah Butir Soal Baru (PG / Esai)
    public function storeSoal(Request $request, $ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.id')
            ->first();

        if (!$ujian) abort(403);

        if ($request->filled('gambar') && !preg_match('~^https?://~i', $request->gambar)) {
            $request->merge(['gambar' => 'https://' . ltrim($request->gambar, '/')]);
        }

        $request->validate([
            'tipe_soal'     => 'required|in:pg,esai',
            'pertanyaan'    => 'required|string',
            'gambar'        => ['nullable', 'url', 'regex:~^https?://[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)+~', 'max:500'],
            'opsi_a'        => 'required_if:tipe_soal,pg|nullable|string',
            'opsi_b'        => 'required_if:tipe_soal,pg|nullable|string',
            'opsi_c'        => 'nullable|string',
            'opsi_d'        => 'nullable|string',
            'opsi_e'        => 'nullable|string',
            'kunci_jawaban' => 'required_if:tipe_soal,pg|nullable|in:A,B,C,D,E',
            'bobot'         => 'required|integer|min:1|max:100',
        ], [
            'opsi_a.required_if'        => 'Opsi A wajib diisi untuk soal Pilihan Ganda.',
            'opsi_b.required_if'        => 'Opsi B wajib diisi untuk soal Pilihan Ganda.',
            'kunci_jawaban.required_if' => 'Kunci jawaban wajib dipilih untuk soal Pilihan Ganda.',
        ]);

        $now = Carbon::now('Asia/Jakarta')->toDateTimeString();

        DB::table('ujian_soals')->insert([
            'ujian_id'      => $ujianId,
            'tipe_soal'     => $request->tipe_soal,
            'pertanyaan'    => $request->pertanyaan,
            'gambar'        => $request->gambar,
            'opsi_a'        => $request->tipe_soal === 'pg' ? $request->opsi_a : null,
            'opsi_b'        => $request->tipe_soal === 'pg' ? $request->opsi_b : null,
            'opsi_c'        => $request->tipe_soal === 'pg' ? $request->opsi_c : null,
            'opsi_d'        => $request->tipe_soal === 'pg' ? $request->opsi_d : null,
            'opsi_e'        => $request->tipe_soal === 'pg' ? $request->opsi_e : null,
            'kunci_jawaban' => $request->tipe_soal === 'pg' ? $request->kunci_jawaban : null,
            'bobot'         => $request->bobot,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        return back()->with('success', 'Butir soal berhasil ditambahkan.');
    }

    // 5b. Perbarui Butir Soal (PG / Esai)
    public function updateSoal(Request $request, $soalId)
    {
        $soal = DB::table('ujian_soals')
            ->join('ujians', 'ujian_soals.ujian_id', '=', 'ujians.id')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujian_soals.id', $soalId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujian_soals.id')
            ->first();

        if (!$soal) abort(403);

        if ($request->filled('gambar') && !preg_match('~^https?://~i', $request->gambar)) {
            $request->merge(['gambar' => 'https://' . ltrim($request->gambar, '/')]);
        }

        $request->validate([
            'tipe_soal'     => 'required|in:pg,esai',
            'pertanyaan'    => 'required|string',
            'gambar'        => ['nullable', 'url', 'regex:~^https?://[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)+~', 'max:500'],
            'opsi_a'        => 'required_if:tipe_soal,pg|nullable|string',
            'opsi_b'        => 'required_if:tipe_soal,pg|nullable|string',
            'opsi_c'        => 'nullable|string',
            'opsi_d'        => 'nullable|string',
            'opsi_e'        => 'nullable|string',
            'kunci_jawaban' => 'required_if:tipe_soal,pg|nullable|in:A,B,C,D,E',
            'bobot'         => 'required|integer|min:1|max:100',
        ], [
            'opsi_a.required_if'        => 'Opsi A wajib diisi untuk soal Pilihan Ganda.',
            'opsi_b.required_if'        => 'Opsi B wajib diisi untuk soal Pilihan Ganda.',
            'kunci_jawaban.required_if' => 'Kunci jawaban wajib dipilih untuk soal Pilihan Ganda.',
        ]);

        DB::table('ujian_soals')->where('id', $soalId)->update([
            'tipe_soal'     => $request->tipe_soal,
            'pertanyaan'    => $request->pertanyaan,
            'gambar'        => $request->gambar,
            'opsi_a'        => $request->tipe_soal === 'pg' ? $request->opsi_a : null,
            'opsi_b'        => $request->tipe_soal === 'pg' ? $request->opsi_b : null,
            'opsi_c'        => $request->tipe_soal === 'pg' ? $request->opsi_c : null,
            'opsi_d'        => $request->tipe_soal === 'pg' ? $request->opsi_d : null,
            'opsi_e'        => $request->tipe_soal === 'pg' ? $request->opsi_e : null,
            'kunci_jawaban' => $request->tipe_soal === 'pg' ? $request->kunci_jawaban : null,
            'bobot'         => $request->bobot,
            'updated_at'    => Carbon::now('Asia/Jakarta')->toDateTimeString(),
        ]);

        return back()->with('success', 'Butir soal berhasil diperbarui.');
    }

    // 6. Hapus Butir Soal
    public function destroySoal($soalId)
    {
        $soal = DB::table('ujian_soals')
            ->join('ujians', 'ujian_soals.ujian_id', '=', 'ujians.id')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujian_soals.id', $soalId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujian_soals.id')
            ->first();

        if (!$soal) abort(403);

        DB::table('ujian_soals')->where('id', $soalId)->delete();

        return back()->with('success', 'Butir soal berhasil dihapus.');
    }

    // 7. Hapus Jadwal Ujian beserta seluruh sesi & jawaban
    public function destroy($ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.id')
            ->first();

        if (!$ujian) abort(403);

        DB::table('ujians')->where('id', $ujianId)->delete();

        return back()->with('success', 'Jadwal ujian berhasil dihapus permanen.');
    }

    // 8. Rekap Hasil Ujian & Koreksi Esai Manual
    public function hasilUjian($ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select(
                'ujians.*',
                'mapels.kelas_id',
                'mapels.nama_mapel',
                'units.singkatan as unit',
                'kelas.nama_kelas'
            )
            ->first();

        if (!$ujian) abort(403);

        $soals = DB::table('ujian_soals')
            ->where('ujian_id', $ujianId)
            ->orderBy('id', 'asc')
            ->get();

        $totalBobot = $soals->sum('bobot');
        $adaEsai = $soals->where('tipe_soal', 'esai')->count() > 0;

        // Ambil seluruh siswa di kelas tersebut beserta status sesinya
        $siswas = $this->getSiswaByKelas($ujian->kelas_id)
            ->leftJoin('ujian_sesis', function ($join) use ($ujianId) {
                $join->on('users.id', '=', 'ujian_sesis.siswa_id')
                     ->where('ujian_sesis.ujian_id', '=', $ujianId);
            })
            ->select(
                'ujian_sesis.*',
                'users.id as siswa_id',
                'users.name as nama_siswa',
                'users.nomor_induk',
                'ujian_sesis.id as sesi_id'
            )
            ->orderBy('users.name', 'asc')
            ->get();

        // Ambil semua jawaban siswa untuk modal koreksi & detail jawaban
        $sesiIds = $siswas->pluck('sesi_id')->filter()->values();
        $jawabansBySesi = collect();
        if ($sesiIds->isNotEmpty()) {
            $jawabansBySesi = DB::table('ujian_jawabans')
                ->whereIn('ujian_sesi_id', $sesiIds)
                ->get()
                ->groupBy('ujian_sesi_id');
        }

        return view('guru.ujian_hasil', compact(
            'ujian',
            'soals',
            'totalBobot',
            'adaEsai',
            'siswas',
            'jawabansBySesi'
        ));
    }

    // 9. Simpan Skor Koreksi Esai Manual & Hitung Ulang Nilai Akhir (Skala 0-100)
    public function simpanKoreksiEsai(Request $request, $sesiId)
    {
        $sesi = DB::table('ujian_sesis')
            ->join('ujians', 'ujian_sesis.ujian_id', '=', 'ujians.id')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujian_sesis.id', $sesiId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujian_sesis.*')
            ->first();

        if (!$sesi) abort(403);

        $soals = DB::table('ujian_soals')
            ->where('ujian_id', $sesi->ujian_id)
            ->get()
            ->keyBy('id');

        $skorInput = $request->input('skor_esai', []);
        $now = Carbon::now('Asia/Jakarta')->toDateTimeString();

        $schema = DB::getSchemaBuilder();
        $kolomSkorJwb = $schema->hasColumn('ujian_jawabans', 'skor_esai') ? 'skor_esai' : 'skor';

        foreach ($skorInput as $soalId => $nilaiDiberikan) {
            if (!isset($soals[$soalId]) || $soals[$soalId]->tipe_soal !== 'esai') {
                continue;
            }

            $maxBobot = (float) $soals[$soalId]->bobot;
            $skorFix = max(0, min($maxBobot, (float) $nilaiDiberikan));

            $cekJawaban = DB::table('ujian_jawabans')
                ->where('ujian_sesi_id', $sesiId)
                ->where('ujian_soal_id', $soalId)
                ->first();

            if ($cekJawaban) {
                DB::table('ujian_jawabans')
                    ->where('id', $cekJawaban->id)
                    ->update([
                        $kolomSkorJwb => $skorFix,
                        'updated_at'  => $now,
                    ]);
            } else {
                DB::table('ujian_jawabans')->insert([
                    'ujian_sesi_id' => $sesiId,
                    'ujian_soal_id' => $soalId,
                    'jawaban_esai'  => null,
                    $kolomSkorJwb   => $skorFix,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        $totalBobot = $soals->sum('bobot');
        $jawabans = DB::table('ujian_jawabans')
            ->where('ujian_sesi_id', $sesiId)
            ->get()
            ->keyBy('ujian_soal_id');

        $poinDiperoleh = 0;
        foreach ($soals as $soalId => $soal) {
            $jwb = $jawabans->get($soalId);
            if (!$jwb) continue;

            if ($soal->tipe_soal === 'pg') {
                $jwbPg = $jwb->jawaban_pg ?? $jwb->jawaban ?? null;
                if ($jwbPg && strtoupper((string) $jwbPg) === strtoupper((string) $soal->kunci_jawaban)) {
                    $poinDiperoleh += (float) $soal->bobot;
                }
            } else {
                $poinDiperoleh += (float) ($jwb->{$kolomSkorJwb} ?? 0);
            }
        }

        $nilaiAkhir = $totalBobot > 0 ? round(($poinDiperoleh / $totalBobot) * 100, 2) : 0;
        $kolomNilaiSesi = $schema->hasColumn('ujian_sesis', 'nilai_akhir') ? 'nilai_akhir' : 'nilai';

        DB::table('ujian_sesis')->where('id', $sesiId)->update([
            $kolomNilaiSesi => $nilaiAkhir,
            'updated_at'     => $now,
        ]);

        return back()->with('success', "Skor esai berhasil disimpan. Nilai akhir diperbarui menjadi {$nilaiAkhir}.");
    }

    // 10. Reset Sesi Ujian Siswa (Izinkan Mengulang Ujian)
    public function resetSesi($sesiId)
    {
        $sesi = DB::table('ujian_sesis')
            ->join('ujians', 'ujian_sesis.ujian_id', '=', 'ujians.id')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->where('ujian_sesis.id', $sesiId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujian_sesis.id')
            ->first();

        if (!$sesi) abort(403);

        DB::table('ujian_jawabans')->where('ujian_sesi_id', $sesiId)->delete();
        DB::table('ujian_sesis')->where('id', $sesiId)->delete();

        return back()->with('success', 'Sesi ujian siswa berhasil di-reset. Siswa dapat mengerjakan ujian kembali.');
    }

    // 11. Export Rekap Nilai CBT ke CSV
    public function exportHasil($ujianId)
    {
        $ujian = DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->where('ujians.id', $ujianId)
            ->where('mapels.guru_id', Auth::id())
            ->select('ujians.*', 'mapels.kelas_id', 'mapels.nama_mapel', 'units.singkatan as unit', 'kelas.nama_kelas')
            ->first();

        if (!$ujian) abort(403);

        $siswas = $this->getSiswaByKelas($ujian->kelas_id)
            ->leftJoin('ujian_sesis', function ($join) use ($ujianId) {
                $join->on('users.id', '=', 'ujian_sesis.siswa_id')
                     ->where('ujian_sesis.ujian_id', '=', $ujianId);
            })
            ->select(
                'ujian_sesis.*',
                'users.nomor_induk',
                'users.name'
            )
            ->orderBy('users.name', 'asc')
            ->get();

        $fileName = 'Hasil_CBT_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $ujian->judul) . '_' . $ujian->nama_kelas . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($siswas) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, ['No', 'NISN', 'Nama Siswa', 'Status Pengerjaan', 'Waktu Mulai', 'Waktu Selesai', 'Pelanggaran Tab', 'Nilai Akhir']);

            foreach ($siswas as $idx => $s) {
                $statusLabel = 'Belum Mengerjakan';
                if (($s->status ?? '') === 'selesai') $statusLabel = 'Selesai';
                elseif (($s->status ?? '') === 'mengerjakan') $statusLabel = 'Sedang Mengerjakan';

                $mulai = $s->waktu_mulai ?? $s->mulai_pada ?? $s->created_at ?? '-';
                $selesai = $s->waktu_selesai ?? $s->selesai_pada ?? $s->updated_at ?? '-';
                $pelanggaran = $s->jumlah_pelanggaran ?? $s->pelanggaran ?? 0;
                $nilai = $s->nilai ?? $s->nilai_akhir ?? $s->skor ?? 0;

                fputcsv($file, [
                    $idx + 1,
                    $s->nomor_induk ?? '-',
                    $s->name,
                    $statusLabel,
                    $mulai,
                    ($s->status ?? '') === 'selesai' ? $selesai : '-',
                    $pelanggaran,
                    ($s->status ?? '') === 'selesai' ? $nilai : '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}