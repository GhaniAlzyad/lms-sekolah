<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nomor_induk' => 'required|string|max:150',
            'password'    => 'required|string|max:255',
        ], [
            'nomor_induk.required' => 'NISN / NUPTK / Username wajib diisi.',
            'password.required'    => 'Kata sandi wajib diisi.',
        ]);

        $identitas = trim($request->input('nomor_induk'));$throttleKey = Str::transliterate(Str::lower($identitas) . '\vert{}' .$request->ip());

        // 1. Proteksi Brute-Force: Maksimal 5 percobaan gagal per 60 detik
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('nomor_induk'))
                ->with('error', "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.");
        }

        // 2. Cari akun berdasarkan nomor_induk (NISN/NUPTK/Username) atau email
        $user = DB::table('users')
            ->where('nomor_induk', $identitas)
            ->orWhere('email', $identitas)
            ->first();

        // 3. Verifikasi password aman (Anti User-Enumeration)
        if (!$user || !Hash::check($request->password,$user->password)) {
            RateLimiter::hit($throttleKey, 60);

            $sisaPercobaan = max(0, 5 - RateLimiter::attempts($throttleKey));$pesanError = 'NISN/NUPTK atau kata sandi tidak sesuai.';
            if ($sisaPercobaan > 0 && $sisaPercobaan <= 2) {$pesanError .= " (Sisa percobaan: {$sisaPercobaan}x sebelum dikunci sementara).";
            }

            return back()
                ->withInput($request->only('nomor_induk'))
                ->with('error', $pesanError);
        }

        // 4. Berhasil login: reset limiter & regenerasi session ID (Anti Session-Fixation)
        RateLimiter::clear($throttleKey);

        Auth::loginUsingId($user->id, $request->boolean('remember'));$request->session()->regenerate();

        if (DB::getSchemaBuilder()->hasColumn('users', 'last_login_at')) {
            DB::table('users')->where('id', $user->id)->update([
                'last_login_at' => Carbon::now('Asia/Jakarta')->toDateTimeString(),
            ]);
        }

        return $this->redirectByRole($user->role);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min'              => 'Kata sandi baru minimal 8 karakter (kombinasi huruf & angka).',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Kata sandi lama yang Anda masukkan salah.');
        }

        if (Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Kata sandi baru tidak boleh sama dengan kata sandi lama.');
        }

        DB::table('users')->where('id', $user->id)->update([
            'password'   => Hash::make($request->password),
            'updated_at' => Carbon::now('Asia/Jakarta')->toDateTimeString(),
        ]);

        $request->session()->regenerate();

        return back()->with('success', 'Kata sandi berhasil diperbarui dengan aman.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem dengan aman.');
    }

    private function redirectByRole($role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru'  => redirect()->route('guru.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => redirect()->route('login'),
        };
    }
}