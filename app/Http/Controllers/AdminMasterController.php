<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminMasterController extends Controller
{
    // --- 1. MANAJEMEN GURU ---

    public function guruIndex()
    {
        $gurus = DB::table('users')->where('role', 'guru')->orderBy('name')->get();
        return view('admin.guru', compact('gurus'));
    }

    public function guruStore(Request $request)
    {
        $request->validate([
            'nomor_induk' => 'required|string|max:50|unique:users,nomor_induk',
            'name'        => 'required|string|max:255',
            'password'    => 'required|string|min:8',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        DB::table('users')->insert([
            'unit_id'     => null,
            'nomor_induk' => trim($request->nomor_induk),
            'name'        => trim($request->name),
            'password'    => Hash::make($request->password),
            'role'        => 'guru',
            'created_at'  => now('Asia/Jakarta'),
            'updated_at'  => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Data Guru berhasil ditambahkan.');
    }

    public function guruUpdate(Request $request, $id)
    {
        $request->validate([
            'nomor_induk' => ['required', 'string', 'max:50', Rule::unique('users', 'nomor_induk')->ignore($id)],
            'name'        => 'required|string|max:255',
            'password'    => 'nullable|string|min:8',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $data = [
            'nomor_induk' => trim($request->nomor_induk),
            'name'        => trim($request->name),
            'updated_at'  => now('Asia/Jakarta'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('users')->where('id', $id)->where('role', 'guru')->update($data);
        return back()->with('success', 'Data Guru berhasil diperbarui.');
    }

    public function guruDestroy($id)
    {
        DB::table('users')->where('id', $id)->where('role', 'guru')->delete();
        return back()->with('success', 'Data Guru berhasil dihapus.');
    }

    // --- 2. MANAJEMEN KELAS & WALI KELAS ---

    public function kelasIndex()
    {
        $units = DB::table('units')->get();
        $gurus = DB::table('users')->where('role', 'guru')->orderBy('name')->get();
        $kelas = DB::table('kelas')
            ->join('units', 'kelas.unit_id', '=', 'units.id')
            ->leftJoin('users', 'kelas.wali_kelas_id', '=', 'users.id')
            ->select('kelas.*', 'units.singkatan as unit', 'users.name as wali_kelas')
            ->orderBy('units.id')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('admin.kelas', compact('units', 'gurus', 'kelas'));
    }

    public function kelasStore(Request $request)
    {
        $request->validate([
            'unit_id'       => 'required|exists:units,id',
            'nama_kelas'    => 'required|string|max:50',
            'tahun_ajaran'  => 'required|string|max:20',
            'semester'      => 'required|in:Ganjil,Genap',
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
        ]);

        DB::table('kelas')->insert([
            'unit_id'       => $request->unit_id,
            'wali_kelas_id' => $request->wali_kelas_id ?: null,
            'nama_kelas'    => trim($request->nama_kelas),
            'tahun_ajaran'  => trim($request->tahun_ajaran),
            'semester'      => $request->semester,
            'created_at'    => now('Asia/Jakarta'),
            'updated_at'    => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Kelas & Wali Kelas berhasil disimpan.');
    }

    public function kelasUpdate(Request $request, $id)
    {
        $request->validate([
            'unit_id'       => 'required|exists:units,id',
            'nama_kelas'    => 'required|string|max:50',
            'tahun_ajaran'  => 'required|string|max:20',
            'semester'      => 'required|in:Ganjil,Genap',
            'wali_kelas_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'guru'),
            ],
        ]);

        DB::table('kelas')->where('id', $id)->update([
            'unit_id'       => $request->unit_id,
            'wali_kelas_id' => $request->wali_kelas_id ?: null,
            'nama_kelas'    => trim($request->nama_kelas),
            'tahun_ajaran'  => trim($request->tahun_ajaran),
            'semester'      => $request->semester,
            'updated_at'    => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Data Kelas berhasil diperbarui.');
    }

    public function kelasDestroy($id)
    {
        DB::table('kelas')->where('id', $id)->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // --- 3. MANAJEMEN SISWA (OTOMATIS MASUK ROMBEL) ---

    public function siswaIndex()
    {
        $kelasList = DB::table('kelas')
            ->join('units', 'kelas.unit_id', '=', 'units.id')
            ->select('kelas.*', 'units.singkatan as unit')
            ->orderBy('units.id')
            ->orderBy('kelas.nama_kelas')
            ->get();

        $siswas = DB::table('users')
            ->join('units', 'users.unit_id', '=', 'units.id')
            ->leftJoin('kelas_siswa', 'users.id', '=', 'kelas_siswa.user_id')
            ->leftJoin('kelas', 'kelas_siswa.kelas_id', '=', 'kelas.id')
            ->where('users.role', 'siswa')
            ->select('users.*', 'units.singkatan as unit', 'kelas.nama_kelas')
            ->orderBy('units.id')
            ->orderBy('kelas.nama_kelas')
            ->orderBy('users.name')
            ->get();

        return view('admin.siswa', compact('kelasList', 'siswas'));
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'kelas_id'    => 'required|exists:kelas,id',
            'nomor_induk' => 'required|string|max:50|unique:users,nomor_induk',
            'name'        => 'required|string|max:255',
            'password'    => 'required|string|min:8',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $kelas = DB::table('kelas')->where('id', $request->kelas_id)->first();
        $now = now('Asia/Jakarta');

        DB::transaction(function () use ($request, $kelas, $now) {
            $siswaId = DB::table('users')->insertGetId([
                'unit_id'     => $kelas->unit_id,
                'nomor_induk' => trim($request->nomor_induk),
                'name'        => trim($request->name),
                'password'    => Hash::make($request->password),
                'role'        => 'siswa',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            DB::table('kelas_siswa')->insert([
                'kelas_id'   => $kelas->id,
                'user_id'    => $siswaId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return back()->with('success', 'Siswa berhasil ditambahkan ke kelas.');
    }

    public function siswaUpdate(Request $request, $id)
    {
        $request->validate([
            'kelas_id'    => 'required|exists:kelas,id',
            'nomor_induk' => ['required', 'string', 'max:50', Rule::unique('users', 'nomor_induk')->ignore($id)],
            'name'        => 'required|string|max:255',
            'password'    => 'nullable|string|min:8',
        ], [
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $kelas = DB::table('kelas')->where('id', $request->kelas_id)->first();
        $now = now('Asia/Jakarta');

        $data = [
            'unit_id'     => $kelas->unit_id,
            'nomor_induk' => trim($request->nomor_induk),
            'name'        => trim($request->name),
            'updated_at'  => $now,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::transaction(function () use ($id, $data, $kelas, $now) {
            DB::table('users')->where('id', $id)->where('role', 'siswa')->update($data);

            $adaRelasi = DB::table('kelas_siswa')->where('user_id', $id)->exists();
            if ($adaRelasi) {
                DB::table('kelas_siswa')->where('user_id', $id)->update([
                    'kelas_id'   => $kelas->id,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('kelas_siswa')->insert([
                    'kelas_id'   => $kelas->id,
                    'user_id'    => $id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return back()->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function siswaDestroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('kelas_siswa')->where('user_id', $id)->delete();
            DB::table('users')->where('id', $id)->where('role', 'siswa')->delete();
        });

        return back()->with('success', 'Data Siswa berhasil dihapus.');
    }

    // --- 4. PLOTTING MATA PELAJARAN (MULTI-KELAS) ---

    public function mapelIndex()
    {
        $mapels = DB::table('mapels')
            ->join('units', 'mapels.unit_id', '=', 'units.id')
            ->join('kelas', 'mapels.kelas_id', '=', 'kelas.id')
            ->join('users', 'mapels.guru_id', '=', 'users.id')
            ->select(
                'mapels.*',
                'units.singkatan as unit',
                'kelas.nama_kelas',
                'users.name as nama_guru'
            )
            ->orderBy('units.id')
            ->orderBy('mapels.nama_mapel')
            ->orderBy('kelas.nama_kelas')
            ->get();

        $gurus = DB::table('users')
            ->where('role', 'guru')
            ->orderBy('name')
            ->get();

        $kelasList = DB::table('kelas')
            ->join('units', 'kelas.unit_id', '=', 'units.id')
            ->select('kelas.*', 'units.singkatan as unit')
            ->orderBy('units.id')
            ->orderBy('kelas.nama_kelas')
            ->get();

        return view('admin.mapel', compact('mapels', 'gurus', 'kelasList'));
    }

    public function mapelStore(Request $request)
    {
        $request->validate([
            'nama_mapel'  => 'required|string|max:150',
            'guru_id'     => ['required', Rule::exists('users', 'id')->where('role', 'guru')],
            'kelas_ids'   => 'required|array|min:1',
            'kelas_ids.*' => 'exists:kelas,id',
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'guru_id.required'    => 'Silakan pilih guru pengampu yang valid.',
            'kelas_ids.required'  => 'Pilih minimal satu kelas untuk mata pelajaran ini.',
            'kelas_ids.min'       => 'Pilih minimal satu kelas untuk mata pelajaran ini.',
        ]);

        $namaMapel = trim($request->nama_mapel);
        $now = now('Asia/Jakarta')->toDateTimeString();

        $kelasTerpilih = DB::table('kelas')
            ->whereIn('id', $request->kelas_ids)
            ->get();

        $berhasil = 0;
        $dilewati = 0;

        foreach ($kelasTerpilih as $kls) {
            $sudahAda = DB::table('mapels')
                ->where('kelas_id', $kls->id)
                ->whereRaw('LOWER(nama_mapel) = ?', [mb_strtolower($namaMapel)])
                ->exists();

            if ($sudahAda) {
                $dilewati++;
                continue;
            }

            DB::table('mapels')->insert([
                'unit_id'    => $kls->unit_id,
                'kelas_id'   => $kls->id,
                'guru_id'    => $request->guru_id,
                'nama_mapel' => $namaMapel,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $berhasil++;
        }

        if ($berhasil === 0) {
            return back()->withInput()->with('error', "Mata pelajaran \"{$namaMapel}\" sudah terdaftar di semua kelas yang dipilih.");
        }

        $pesan = "Berhasil mem-plotting \"{$namaMapel}\" ke {$berhasil} kelas.";
        if ($dilewati > 0) {
            $pesan .= " ({$dilewati} kelas dilewati karena mapel tersebut sudah ada).";
        }

        return back()->with('success', $pesan);
    }

    public function mapelUpdate(Request $request, $id)
    {
        $request->validate([
            'kelas_id'   => 'required|exists:kelas,id',
            'guru_id'    => ['required', Rule::exists('users', 'id')->where('role', 'guru')],
            'nama_mapel' => 'required|string|max:150',
        ]);

        $kelas = DB::table('kelas')->where('id', $request->kelas_id)->first();

        DB::table('mapels')->where('id', $id)->update([
            'unit_id'    => $kelas->unit_id,
            'kelas_id'   => $kelas->id,
            'guru_id'    => $request->guru_id,
            'nama_mapel' => trim($request->nama_mapel),
            'updated_at' => now('Asia/Jakarta'),
        ]);

        return back()->with('success', 'Data Mata Pelajaran berhasil diperbarui.');
    }

    public function mapelDestroy($id)
    {
        DB::table('mapels')->where('id', $id)->delete();
        return back()->with('success', 'Mata Pelajaran berhasil dihapus.');
    }

    public function siswaImport(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $path = $request->file('file_csv')->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (count($lines) < 2) {
            return back()->withErrors(['file_csv' => 'File CSV kosong atau tidak memiliki data.']);
        }

        $delimiter = str_contains($lines[0], ';') ? ';' : ',';
        $berhasil = 0;
        $now = now('Asia/Jakarta');

        DB::transaction(function () use ($lines, $delimiter, &$berhasil, $now) {
            foreach (array_slice($lines, 1) as $line) {
                $row = str_getcsv($line, $delimiter);
                if (count($row) < 3) continue;

                // Sanitasi formula CSV injection (=, +, -, @)
                $nisn = ltrim(trim($row[0]), '=+-@');
                $nama = ltrim(trim($row[1]), '=+-@');
                $namaKelas = trim($row[2]);

                $kelas = DB::table('kelas')->whereRaw('LOWER(nama_kelas) = ?', [strtolower($namaKelas)])->first();
                if (!$kelas || empty($nisn) || empty($nama)) continue;

                $existingUser = DB::table('users')->where('nomor_induk', $nisn)->exists();
                if ($existingUser) continue;

                // Sandi awal unik berdasarkan NISN siswa (lebih aman daripada sandi seragam)
                $userId = DB::table('users')->insertGetId([
                    'unit_id'     => $kelas->unit_id,
                    'nomor_induk' => $nisn,
                    'name'        => $nama,
                    'role'        => 'siswa',
                    'password'    => Hash::make($nisn),
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);

                DB::table('kelas_siswa')->insert([
                    'kelas_id'   => $kelas->id,
                    'user_id'    => $userId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $berhasil++;
            }
        });

        return back()->with('success', "$berhasil data siswa berhasil diimpor (Kata sandi awal = NISN masing-masing siswa).");
    }
}