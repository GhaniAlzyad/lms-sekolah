<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GuruUjianController extends Controller
{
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
}