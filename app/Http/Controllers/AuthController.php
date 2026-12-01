<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ==================== //daftar //register //akun ====================
    public function showRegister()
    {
        return view('auth.register', ['jurusans' => Jurusan::orderBy('nama')->get()]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'angkatan' => ['required', 'digits:4', 'integer', 'min:1990', 'max:'.date('Y')],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username tersebut sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'angkatan.required' => 'Tahun lulus wajib diisi.',
            'angkatan.digits' => 'Tahun lulus harus 4 digit angka.',
            'angkatan.min' => 'Tahun lulus minimal 1990.',
            'angkatan.max' => 'Tahun lulus tidak boleh melebihi tahun sekarang.',
            'jurusan_id.required' => 'Jurusan wajib dipilih.',
            'jurusan_id.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => strtolower($validated['username']),
                'password' => Hash::make($validated['password']),
                'role' => 'alumni',
            ]);

            AlumniProfile::create([
                'user_id' => $user->id,
                'jurusan_id' => $validated['jurusan_id'],
                'angkatan' => $validated['angkatan'],
                'status_saat_ini' => 'Belum Bekerja',
                'status_verifikasi' => 'pending',
            ]);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('alumni.status')
            ->with('success', 'Pendaftaran berhasil! Akun kamu sedang menunggu verifikasi admin sekolah.');
    }

    // ==================== //login //logout //akun ====================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors(['username' => 'Username atau password salah, coba lagi!'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->intended('/admin')->with('success', 'Selamat datang kembali, Admin.');
        }

        if ($user->alumniProfile?->status_verifikasi === 'verified') {
            return redirect()->intended('/')->with('success', 'Berhasil masuk ke portal Jejak Alumni.');
        }

        return redirect()->route('alumni.status');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu sudah keluar dari akun.');
    }

    // ==================== //password //akun ====================
    public function editPassword()
    {
        return view('auth.password');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dengan password lama.',
        ]);

        $request->user()->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Password akun berhasil diperbarui.');
    }
}
