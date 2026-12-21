<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['kamar.kost.fotos'])
            ->where('id_mahasiswa', auth()->id())
            ->orderByDesc('waktu_booking')
            ->get();

        return view('mahasiswa.bookings', compact('bookings'));
    }

    public function store(Request $request, $id_kamar)
    {
        $kamar = Kamar::with('kost')->findOrFail($id_kamar);

        if (!$kamar->cekKetersediaan()) {
            return back()->withErrors(['kamar' => 'Maaf, kamar ini sudah penuh (jumlah tersedia: 0).']);
        }

        $data = $request->validate([
            'tanggal_masuk' => ['required', 'date', 'after_or_equal:today'],
            'durasi_sewa' => ['required', 'string', 'max:50'],
            'nama_penyewa' => ['required', 'string', 'max:255'],
            'no_hp_penyewa' => ['required', 'string', 'max:30'],
        ]);

        Booking::create([
            'id_mahasiswa' => auth()->id(),
            'id_kamar' => $kamar->id_kamar,
            'waktu_booking' => now(),
            'tanggal_masuk' => $data['tanggal_masuk'],
            'durasi_sewa' => $data['durasi_sewa'],
            'nama_penyewa' => $data['nama_penyewa'],
            'no_hp_penyewa' => $data['no_hp_penyewa'],
            'status_booking' => 'Menunggu Konfirmasi',
        ]);

        return redirect()->route('mahasiswa.bookings')
            ->with('success', 'Booking berhasil dikirim! Status saat ini: Menunggu Konfirmasi.');
    }

    public function cancel($id)
    {
        $booking = Booking::where('id_mahasiswa', auth()->id())->findOrFail($id);

        if ($booking->status_booking !== 'Menunggu Konfirmasi') {
            return back()->withErrors(['booking' => 'Booking hanya dapat dibatalkan saat masih Menunggu Konfirmasi.']);
        }

        $booking->update(['status_booking' => 'Dibatalkan']);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
