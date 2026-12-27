<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Favorit;
use App\Models\Kost;
use Illuminate\Http\Request;

class KostPublicController extends Controller
{
    public function beranda()
    {
        $kosts = Kost::tayang()->with(['fotos', 'kamars', 'fasilitas'])->latest()->take(3)->get();
        $kecamatans = Kost::tayang()->distinct()->pluck('kecamatan');

        return view('public.beranda', compact('kosts', 'kecamatans'));
    }

    public function index(Request $request)
    {
        $query = Kost::tayang()->with(['fotos', 'kamars', 'fasilitas']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_kost', 'like', "%{$q}%")
                    ->orWhere('alamat', 'like', "%{$q}%")
                    ->orWhere('kecamatan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('tipe_kost')) {
            $query->where('tipe_kost', $request->tipe_kost);
        }

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('harga_max')) {
            $max = (float) $request->harga_max;
            $query->whereHas('kamars', fn ($q) => $q->where('harga_sewa', '<=', $max));
        }

        if ($request->filled('fasilitas')) {
            $fasilitasIds = (array) $request->fasilitas;
            foreach ($fasilitasIds as $fid) {
                $query->whereHas('fasilitas', fn ($q) => $q->where('fasilitas.id_fasilitas', $fid));
            }
        }

        $kosts = $query->get();

        // Sorting
        if ($request->get('sort') === 'termurah') {
            $kosts = $kosts->sortBy(fn ($k) => $k->harga_terendah ?? PHP_INT_MAX)->values();
        } elseif ($request->get('sort') === 'termahal') {
            $kosts = $kosts->sortByDesc(fn ($k) => $k->harga_terendah ?? 0)->values();
        } else {
            $kosts = $kosts->sortByDesc('created_at')->values();
        }

        $kecamatans = Kost::tayang()->distinct()->pluck('kecamatan');
        $fasilitasList = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('public.index', compact('kosts', 'kecamatans', 'fasilitasList'));
    }

    public function show($id)
    {
        $kost = Kost::with(['fotos', 'kamars.fasilitas', 'fasilitas', 'pemilik'])
            ->findOrFail($id);

        if ($kost->status_verifikasi !== 'Terverifikasi' || $kost->status_tayang !== 'Tayang') {
            $user = auth()->user();
            if (!$user || (!$user->isAdmin() && $user->id_pengguna !== $kost->id_pemilik)) {
                abort(404);
            }
        }

        $isFavorited = false;
        if (auth()->check() && auth()->user()->isMahasiswa()) {
            $isFavorited = Favorit::where('id_mahasiswa', auth()->id())
                ->where('id_kost', $kost->id_kost)
                ->exists();
        }

        return view('public.show', compact('kost', 'isFavorited'));
    }
}
