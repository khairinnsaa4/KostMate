<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function resolveBookingKamar(Request $request): ?Kamar
    {
        if ($request->filled('booking_kamar')) {
            $kamar = Kamar::with('kost')->find($request->integer('booking_kamar'));
            if ($kamar) {
                $request->session()->put('url.intended', route('mahasiswa.booking.create', $kamar->id_kamar));
                return $kamar;
            }
        }

        $intendedPath = parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);

        if (is_string($intendedPath) && preg_match('#/mahasiswa/booking/([0-9]+)$#', $intendedPath, $matches)) {
            return Kamar::with('kost')->find($matches[1]);
        }

        return null;
    }

    public function showLogin(Request $request)
    {
        $bookingKamar = $this->resolveBookingKamar($request);

        return view('auth.login', compact('bookingKamar'));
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
            'admin' => redirect()->route('admin.dashboard'),
            'pemilik' => redirect()->route('pemilik.dashboard'),
            default => redirect()->intended(route('home')),
        };
    }

    public function showRegister(Request $request)
    {
        $bookingKamar = $this->resolveBookingKamar($request);

        return view('auth.register', compact('bookingKamar'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'no_hp' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'peran' => ['required', 'in:mahasiswa,pemilik'],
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
        $request->session()->regenerate();

        if ($user->isPemilik()) {
            return redirect()->route('pemilik.dashboard')->with('success', 'Akun pemilik berhasil dibuat.');
        }

        return redirect()->intended(route('home'))->with('success', 'Selamat datang di KostMate!');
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
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('foto_profil')) {
            $data['foto_profil'] = $request->file('foto_profil')->store('profil', 'public');
        } else {
            unset($data['foto_profil']);
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth()->user();

        if (!Hash::check($data['current_password'], $user->password_hash)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->update([
            'password_hash' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}
