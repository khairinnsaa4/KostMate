<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Favorit;
use App\Models\Kamar;
use App\Models\Kost;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::with(['kamar.kost'])
            ->where('id_mahasiswa', auth()->id())
            ->orderByDesc('waktu_booking')
            ->get();

        $stats = [
            'total' => $bookings->count(),
            'menunggu' => $bookings->where('status_booking', 'Menunggu Konfirmasi')->count(),
            'dikonfirmasi' => $bookings->where('status_booking', 'Dikonfirmasi')->count(),
        ];

        return view('mahasiswa.dashboard', compact('bookings', 'stats'));
    }

    public function index()
    {
        $bookings = Booking::with(['kamar.kost.fotos'])
            ->where('id_mahasiswa', auth()->id())
            ->orderByDesc('waktu_booking')
            ->get();

        return view('mahasiswa.bookings', compact('bookings'));
    }

    public function favorit()
    {
        $favorits = auth()->user()
            ->favoritKosts()
            ->tayang()
            ->with(['fotos', 'kamars', 'fasilitas'])
            ->latest('favorits.created_at')
            ->get();

        return view('mahasiswa.favorit', compact('favorits'));
    }

    public function toggleFavorit(Request $request, $id_kost)
    {
        $kost = Kost::tayang()->findOrFail($id_kost);
        $userId = auth()->id();

        $existing = Favorit::where('id_mahasiswa', $userId)
            ->where('id_kost', $kost->id_kost)
            ->first();

        if ($existing) {
            $existing->delete();
            $saved = false;
            $message = 'Kost dihapus dari daftar favorit.';
        } else {
            Favorit::create([
                'id_mahasiswa' => $userId,
                'id_kost' => $kost->id_kost,
            ]);
            $saved = true;
            $message = 'Kost disimpan ke daftar favorit.';
        }

        if ($request->expectsJson()) {
            return response()->json(['saved' => $saved, 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function destroyFavorit($id_kost)
    {
        Favorit::where('id_mahasiswa', auth()->id())
            ->where('id_kost', $id_kost)
            ->delete();

        return back()->with('success', 'Kost dihapus dari daftar favorit.');
    }

    public function create($id_kamar)
    {
        $kamar = Kamar::with(['kost.fotos'])
            ->whereHas('kost', fn ($query) => $query->tayang())
            ->findOrFail($id_kamar);

        if (!$kamar->cekKetersediaan()) {
            return redirect()->route('kost.show', $kamar->id_kost)
                ->withErrors(['kamar' => 'Maaf, kamar ini sudah penuh.']);
        }

        return view('mahasiswa.booking_form', compact('kamar'));
    }

    public function store(Request $request, $id_kamar)
    {
        $kamar = Kamar::with('kost')
            ->whereHas('kost', fn ($query) => $query->tayang())
            ->findOrFail($id_kamar);

        if (!$kamar->cekKetersediaan()) {
            return back()->withErrors(['kamar' => 'Maaf, kamar ini sudah penuh (jumlah tersedia: 0).']);
        }

        $data = $request->validate([
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'durasi_sewa' => ['required', 'string', 'max:50'],
            'nama_penyewa' => ['required', 'string', 'max:255'],
            'no_hp_penyewa' => ['required', 'string', 'max:30'],
        ]);

        $booking = Booking::create([
            'id_mahasiswa' => auth()->id(),
            'id_kamar' => $kamar->id_kamar,
            'waktu_booking' => now(),
            'tanggal_masuk' => $data['tanggal_masuk'],
            'durasi_sewa' => $data['durasi_sewa'],
            'nama_penyewa' => $data['nama_penyewa'],
            'no_hp_penyewa' => $data['no_hp_penyewa'],
            'status_booking' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('mahasiswa.booking.show', $booking->id_booking)
            ->with('success', 'Booking berhasil diajukan.');
    }

    public function show($id)
    {
        $booking = Booking::with(['kamar.kost.pemilik', 'kamar.kost.fotos'])
            ->where('id_mahasiswa', auth()->id())
            ->findOrFail($id);

        return view('mahasiswa.booking_detail', compact('booking'));
    }

    public function cancel($id)
    {
        return DB::transaction(function () use ($id) {
            $booking = Booking::where('id_mahasiswa', auth()->id())
                ->lockForUpdate()
                ->findOrFail($id);

            if ($booking->status_booking !== 'Menunggu Konfirmasi') {
                return back()->withErrors(['booking' => 'Booking hanya dapat dibatalkan saat masih Menunggu Konfirmasi.']);
            }

            $booking->update(['status_booking' => 'Dibatalkan']);

            return back()->with('success', 'Booking berhasil dibatalkan.');
        });
    }
}
