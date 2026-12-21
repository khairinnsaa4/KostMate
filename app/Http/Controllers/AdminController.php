<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $stats = [
            'total_pengguna' => Pengguna::count(),
            'mahasiswa' => Pengguna::where('peran', 'mahasiswa')->count(),
            'pemilik' => Pengguna::where('peran', 'pemilik')->count(),
            'total_kost' => Kost::count(),
            'menunggu_verifikasi' => Kost::where('status_verifikasi', 'Menunggu Verifikasi')->count(),
            'terverifikasi' => Kost::where('status_verifikasi', 'Terverifikasi')->count(),
            'perlu_perbaikan' => Kost::where('status_verifikasi', 'Perlu Perbaikan')->count(),
        ];

        $activeStatus = $request->get('status', 'Menunggu Verifikasi');
        if (!in_array($activeStatus, ['Menunggu Verifikasi', 'Terverifikasi', 'Perlu Perbaikan'])) {
            $activeStatus = 'Menunggu Verifikasi';
        }

        $antreanVerifikasi = Kost::with(['pemilik'])
            ->where('status_verifikasi', $activeStatus)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'antreanVerifikasi', 'activeStatus'));
    }

    public function verifikasi(Request $request)
    {
        $antrean = Kost::with(['pemilik', 'fotos', 'kamars', 'fasilitas'])
            ->where('status_verifikasi', 'Menunggu Verifikasi')
            ->latest()
            ->get();

        $selected = $request->filled('kost')
            ? $antrean->firstWhere('id_kost', $request->kost) ?? $antrean->first()
            : $antrean->first();

        return view('admin.verifikasi', compact('antrean', 'selected'));
    }

    public function setujuKost($id)
    {
        $kost = Kost::findOrFail($id);
        $kost->update([
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
            'catatan_admin' => null,
        ]);

        return redirect()->route('admin.verifikasi')
            ->with('success', "Kost '{$kost->nama_kost}' disetujui dan langsung tayang di website.");
    }

    public function kembalikanKost(Request $request, $id)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ]);

        $kost = Kost::findOrFail($id);
        $kost->update([
            'status_verifikasi' => 'Perlu Perbaikan',
            'status_tayang' => 'Nonaktif',
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return redirect()->route('admin.verifikasi')
            ->with('success', "Kost '{$kost->nama_kost}' dikembalikan ke pemilik untuk perbaikan.");
    }

    public function kostList(Request $request)
    {
        $query = Kost::with(['pemilik', 'kamars'])->latest();

        if ($request->filled('status')) {
            $query->where('status_verifikasi', $request->status);
        }

        $kosts = $query->get();
        return view('admin.kosts', compact('kosts'));
    }

    public function kostDetail($id)
    {
        $kost = Kost::with(['pemilik', 'fotos', 'kamars', 'fasilitas'])->findOrFail($id);
        return view('admin.kost-detail', compact('kost'));
    }

    public function toggleStatusTayang($id)
    {
        $kost = Kost::findOrFail($id);
        if ($kost->status_verifikasi !== 'Terverifikasi') {
            return back()->withErrors(['kost' => 'Kost hanya dapat ditayangkan setelah berstatus Terverifikasi.']);
        }

        $kost->update([
            'status_tayang' => $kost->status_tayang === 'Tayang' ? 'Nonaktif' : 'Tayang',
        ]);

        return back()->with('success', 'Status tayang kost diperbarui.');
    }

    public function penggunaList(Request $request)
    {
        $query = Pengguna::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        if ($request->filled('peran')) {
            $query->where('peran', $request->peran);
        }

        if ($request->filled('status_akun')) {
            $query->where('status_akun', $request->status_akun);
        }

        $penggunas = $query->withCount(['bookings', 'kosts'])->latest()->get();
        $totalPengguna = Pengguna::count();

        return view('admin.pengguna', compact('penggunas', 'totalPengguna'));
    }

    public function storePemilik(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:pengguna,email'],
            'no_hp' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        Pengguna::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'peran' => 'pemilik',
            'password_hash' => Hash::make($data['password']),
            'status_akun' => 'aktif',
        ]);

        return back()->with('success', "Akun pemilik kost '{$data['nama']}' berhasil didaftarkan.");
    }

    public function toggleStatusAkun($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        if ($pengguna->id_pengguna === auth()->id()) {
            return back()->withErrors(['akun' => 'Anda tidak dapat menonaktifkan akun sendiri.']);
        }

        $pengguna->update([
            'status_akun' => $pengguna->status_akun === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return back()->with('success', "Status akun {$pengguna->nama} diperbarui.");
    }
}
