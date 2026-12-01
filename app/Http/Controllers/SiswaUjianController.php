<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SiswaUjianController extends Controller
{
    // Helper: Pastikan siswa terdaftar di kelas mapel ujian tersebut
    private function getUjianUntukSiswa($ujianId)
    {
        return DB::table('ujians')
            ->join('mapels', 'ujians.mapel_id', '=', 'mapels.id')
            ->join('kelas_siswa', 'mapels.kelas_id', '=', 'kelas_siswa.kelas_id')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->where('ujians.id', $ujianId)
            ->where('ujians.is_active', true)
            ->where('kelas_siswa.user_id', Auth::id())
            ->select(
                'ujians.*',
                'mapels.nama_mapel',
                'units.singkatan as unit',
                'kelas.nama_kelas'
            )
            ->first();
    }

    // 1. Mulai atau Lanjutkan Sesi Ujian
    public function kerjakan($ujianId)
    {
        $ujian = $this->getUjianUntukSiswa($ujianId);
        if (!$ujian) abort(403, 'Ujian tidak ditemukan atau belum diterbitkan.');

        $now = Carbon::now('Asia/Jakarta');
        $waktuMulai = Carbon::parse($ujian->waktu_mulai, 'Asia/Jakarta');
        $waktuSelesai = Carbon::parse($ujian->waktu_selesai, 'Asia/Jakarta');

        $sesi = DB::table('ujian_sesis')
            ->where('ujian_id', $ujianId)
            ->where('siswa_id', Auth::id())
            ->first();

        if ($sesi && $sesi->status === 'selesai') {
            return redirect()->route('siswa.ujian.hasil', $ujianId);
        }

        if (!$sesi) {
            if ($now->lt($waktuMulai)) {
                return back()->with('error', 'Ujian belum dimulai. Jadwal mulai: ' . $waktuMulai->format('d M Y, H:i') . ' WIB.');
            }
            if ($now->gt($waktuSelesai)) {
                return back()->with('error', 'Waktu pelaksanaan ujian ini sudah berakhir.');
            }

            $batasDurasi = $now->copy()->addMinutes($ujian->durasi_menit);
            $batasWaktu = $batasDurasi->gt($waktuSelesai) ? $waktuSelesai : $batasDurasi;

            $sesiId = DB::table('ujian_sesis')->insertGetId([
                'ujian_id'    => $ujianId,
                'siswa_id'    => Auth::id(),
                'mulai_pada'  => $now->toDateTimeString(),
                'batas_waktu' => $batasWaktu->toDateTimeString(),
                'status'      => 'mengerjakan',
                'created_at'  => $now->toDateTimeString(),
                'updated_at'  => $now->toDateTimeString(),
            ]);

            $sesi = DB::table('ujian_sesis')->where('id', $sesiId)->first();
        } else {
            $batasWaktu = Carbon::parse($sesi->batas_waktu, 'Asia/Jakarta');
            if ($now->gte($batasWaktu)) {
                $this->prosesSelesaiUjian($sesi, $ujian);
                return redirect()->route('siswa.ujian.hasil', $ujianId)
                    ->with('info', 'Waktu ujian telah habis dan jawabanmu otomatis dikumpulkan.');
            }
        }

        // Ambil soal TANPA kunci_jawaban agar tidak bocor di DOM/Network
        $soals = DB::table('ujian_soals')
            ->where('ujian_id', $ujianId)
            ->select('id', 'tipe_soal', 'pertanyaan', 'gambar', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e', 'bobot')
            ->orderBy('id', 'asc')
            ->get();

        if ($ujian->acak_soal) {
            $soalsArray = $soals->all();
            mt_srand($sesi->id);
            shuffle($soalsArray);
            mt_srand();
            $soals = collect($soalsArray);
        }

        $jawabanTersimpan = DB::table('ujian_jawabans')
            ->where('ujian_sesi_id', $sesi->id)
            ->get()
            ->keyBy('ujian_soal_id');

        $sisaDetik = max(0, $now->diffInSeconds(Carbon::parse($sesi->batas_waktu, 'Asia/Jakarta'), false));

        return view('siswa.ujian_kerjakan', compact('ujian', 'sesi', 'soals', 'jawabanTersimpan', 'sisaDetik'));
    }

    // 2. Auto-Save Jawaban per Soal via Fetch JSON
    public function simpanJawaban(Request $request, $ujianId)
    {
        $ujian = $this->getUjianUntukSiswa($ujianId);
        if (!$ujian) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        $sesi = DB::table('ujian_sesis')
            ->where('ujian_id', $ujianId)
            ->where('siswa_id', Auth::id())
            ->where('status', 'mengerjakan')
            ->first();

        if (!$sesi) {
            return response()->json(['status' => 'expired'], 403);
        }

        $now = Carbon::now('Asia/Jakarta');
        if ($now->gt(Carbon::parse($sesi->batas_waktu, 'Asia/Jakarta')->addSeconds(15))) {
            $this->prosesSelesaiUjian($sesi, $ujian);
            return response()->json(['status' => 'timeout'], 403);
        }

        $request->validate([
            'soal_id'      => 'required|integer',
            'jawaban_pg'   => 'nullable|in:A,B,C,D,E',
            'jawaban_esai' => 'nullable|string|max:20000',
        ]);

        $soal = DB::table('ujian_soals')
            ->where('id', $request->soal_id)
            ->where('ujian_id', $ujianId)
            ->first();

        if (!$soal) {
            return response()->json(['status' => 'invalid_soal'], 404);
        }

        $isBenar = null;
        if ($soal->tipe_soal === 'pg' && $request->filled('jawaban_pg')) {
            $isBenar = (strtoupper($request->jawaban_pg) === strtoupper((string) $soal->kunci_jawaban));
        }

        $existing = DB::table('ujian_jawabans')
            ->where('ujian_sesi_id', $sesi->id)
            ->where('ujian_soal_id', $soal->id)
            ->first();

        $payload = [
            'jawaban_pg'   => $soal->tipe_soal === 'pg' ? $request->jawaban_pg : null,
            'jawaban_esai' => $soal->tipe_soal === 'esai' ? $request->jawaban_esai : null,
            'is_benar'     => $isBenar,
            'updated_at'   => $now->toDateTimeString(),
        ];

        if ($existing) {
            DB::table('ujian_jawabans')->where('id', $existing->id)->update($payload);
        } else {
            $payload['ujian_sesi_id'] = $sesi->id;
            $payload['ujian_soal_id'] = $soal->id;
            $payload['created_at']    = $now->toDateTimeString();
            DB::table('ujian_jawabans')->insert($payload);
        }

        return response()->json(['status' => 'saved']);
    }

    // 3. Catat Pelanggaran Pindah Tab
    public function catatPelanggaran($ujianId)
    {
        $sesi = DB::table('ujian_sesis')
            ->where('ujian_id', $ujianId)
            ->where('siswa_id', Auth::id())
            ->where('status', 'mengerjakan')
            ->first();

        if ($sesi) {
            DB::table('ujian_sesis')->where('id', $sesi->id)->increment('pelanggaran_tab');
            return response()->json(['pelanggaran' => $sesi->pelanggaran_tab + 1]);
        }

        return response()->json(['status' => 'ignored']);
    }

    // 4. Selesaikan Ujian & Hitung Nilai Otomatis
    public function selesai(Request $request, $ujianId)
    {
        $ujian = $this->getUjianUntukSiswa($ujianId);
        if (!$ujian) abort(403);

        $sesi = DB::table('ujian_sesis')
            ->where('ujian_id', $ujianId)
            ->where('siswa_id', Auth::id())
            ->first();

        if (!$sesi) abort(404);

        if ($sesi->status !== 'selesai') {
            $this->prosesSelesaiUjian($sesi, $ujian);
        }

        return redirect()->route('siswa.ujian.hasil', $ujianId)
            ->with('success', 'Ujian telah selesai dan jawabanmu berhasil dikumpulkan.');
    }

    // Helper: Kalkulasi Skor PG & Tutup Sesi secara Atomik
    private function prosesSelesaiUjian($sesi, $ujian)
    {
        DB::transaction(function () use ($sesi, $ujian) {
            $soals = DB::table('ujian_soals')->where('ujian_id', $ujian->id)->get();
            $jawabans = DB::table('ujian_jawabans')
                ->where('ujian_sesi_id', $sesi->id)
                ->get()
                ->keyBy('ujian_soal_id');

            $totalBobotSemua = $soals->sum('bobot');
            $poinPgDidapat = 0;
            $adaEsai = false;

            foreach ($soals as $soal) {
                if ($soal->tipe_soal === 'esai') {
                    $adaEsai = true;
                    continue;
                }

                $jwb = $jawabans->get($soal->id);
                if ($jwb && $jwb->jawaban_pg && strtoupper($jwb->jawaban_pg) === strtoupper((string) $soal->kunci_jawaban)) {
                    $poinPgDidapat += $soal->bobot;
                    DB::table('ujian_jawabans')->where('id', $jwb->id)->update(['is_benar' => true]);
                } elseif ($jwb) {
                    DB::table('ujian_jawabans')->where('id', $jwb->id)->update(['is_benar' => false]);
                }
            }

            $nilaiPg = $totalBobotSemua > 0 ? round(($poinPgDidapat / $totalBobotSemua) * 100, 2) : 0;

            DB::table('ujian_sesis')->where('id', $sesi->id)->update([
                'status'       => 'selesai',
                'selesai_pada' => Carbon::now('Asia/Jakarta')->toDateTimeString(),
                'nilai_pg'     => $nilaiPg,
                'nilai_akhir'  => $adaEsai ? null : $nilaiPg,
                'updated_at'   => Carbon::now('Asia/Jakarta')->toDateTimeString(),
            ]);
        });
    }

    // 5. Halaman Ringkasan Setelah Ujian Selesai
    public function hasil($ujianId)
    {
        $ujian = $this->getUjianUntukSiswa($ujianId);
        if (!$ujian) abort(403);

        $sesi = DB::table('ujian_sesis')
            ->where('ujian_id', $ujianId)
            ->where('siswa_id', Auth::id())
            ->where('status', 'selesai')
            ->first();

        if (!$sesi) {
            return redirect()->route('siswa.ujian.kerjakan', $ujianId);
        }

        $jumlahSoal = DB::table('ujian_soals')->where('ujian_id', $ujianId)->count();
        $jumlahEsai = DB::table('ujian_soals')->where('ujian_id', $ujianId)->where('tipe_soal', 'esai')->count();
        $jumlahDijawab = DB::table('ujian_jawabans')
            ->where('ujian_sesi_id', $sesi->id)
            ->where(function ($q) {
                $q->whereNotNull('jawaban_pg')->orWhereNotNull('jawaban_esai');
            })
            ->count();

        return view('siswa.ujian_hasil', compact('ujian', 'sesi', 'jumlahSoal', 'jumlahEsai', 'jumlahDijawab'));
    }
}