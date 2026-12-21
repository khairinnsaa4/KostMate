<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = Pengguna::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        if ($user->status_akun !== 'aktif') {
            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan oleh Admin.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return match ($user->peran) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'pemilik' => redirect()->intended(route('pemilik.dashboard')),
            default => redirect()->intended(route('home')),
        };
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'no_hp' => ['required', 'string', 'max:30'],
            'peran' => ['required', 'in:mahasiswa,pemilik'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'peran' => $data['peran'],
            'password_hash' => Hash::make($data['password']),
            'status_akun' => 'aktif',
        ]);

        Auth::login($user);

        return $user->peran === 'pemilik'
            ? redirect()->route('pemilik.dashboard')->with('success', 'Registrasi berhasil! Silakan tambah data kost Anda.')
            : redirect()->route('home')->with('success', 'Selamat datang di KostMate!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function profil()
    {
        return view('mahasiswa.profil', ['user' => auth()->user()]);
    }

    public function updateProfil(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:30'],
        ]);

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
