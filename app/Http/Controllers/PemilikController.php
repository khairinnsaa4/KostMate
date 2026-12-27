<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\Kamar;
use App\Models\Kost;
use App\Services\KostPhotoStorage;
use Cloudinary\Api\Exception\ApiError;
use Cloudinary\Exception\ConfigurationException;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

class PemilikController extends Controller
{
    public function dashboard()
    {
        $pemilikId = auth()->id();
        $kosts = Kost::with(['kamars', 'fotos'])
            ->where('id_pemilik', $pemilikId)
            ->latest()
            ->get();

        $bookingMasukCount = Booking::whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', $pemilikId))
            ->where('status_booking', 'Menunggu Konfirmasi')
            ->count();

        $totalKamarTersedia = $kosts->sum(fn ($k) => $k->kamars->sum('jumlah_tersedia'));

        return view('pemilik.dashboard', compact('kosts', 'bookingMasukCount', 'totalKamarTersedia'));
    }

    public function kostList()
    {
        $kosts = Kost::with(['kamars', 'fotos'])->where('id_pemilik', auth()->id())->latest()->get();
        return view('pemilik.kosts', compact('kosts'));
    }

    public function fotoList()
    {
        $kosts = Kost::with('fotos')->where('id_pemilik', auth()->id())->latest()->get();
        return view('pemilik.fotos', compact('kosts'));
    }

    public function kamarList()
    {
        $kosts = Kost::with('kamars.fasilitas')->where('id_pemilik', auth()->id())->latest()->get();
        return view('pemilik.kamar', compact('kosts'));
    }

    public function profil()
    {
        $user = auth()->user();
        $kosts = Kost::with('kamars')->where('id_pemilik', $user->id_pengguna)->get();
        $totalKost = $kosts->count();
        $totalKamar = $kosts->sum(fn ($k) => $k->kamars->sum('jumlah_kamar'));
        $totalBooking = Booking::whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', $user->id_pengguna))->count();

        return view('pemilik.profil', compact('user', 'totalKost', 'totalKamar', 'totalBooking'));
    }

    public function updateProfil(Request $request)
    {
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

        auth()->user()->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function createKost()
    {
        $fasilitasList = Fasilitas::orderBy('nama_fasilitas')->get();
        return view('pemilik.kost_form', ['kost' => null, 'fasilitasList' => $fasilitasList]);
    }

    public function storeKost(Request $request)
    {
        $data = $request->validate([
            'nama_kost' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'tipe_kost' => ['required', 'in:Putra,Putri,Campur'],
            'aturan' => ['nullable', 'string'],
            'no_whatsapp' => ['required', 'string', 'max:30'],
            'link_google_maps' => ['nullable', 'url', 'max:500'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id_fasilitas'],
        ]);

        $kost = Kost::create([
            'id_pemilik' => auth()->id(),
            'nama_kost' => $data['nama_kost'],
            'alamat' => $data['alamat'],
            'kecamatan' => $data['kecamatan'],
            'deskripsi' => $data['deskripsi'],
            'tipe_kost' => $data['tipe_kost'],
            'aturan' => $data['aturan'] ?? null,
            'no_whatsapp' => $data['no_whatsapp'],
            'link_google_maps' => $data['link_google_maps'] ?? null,
            'status_verifikasi' => 'Menunggu Verifikasi',
            'status_tayang' => 'Nonaktif',
        ]);

        if (!empty($data['fasilitas'])) {
            $kost->fasilitas()->sync($data['fasilitas']);
        }

        return redirect()->route('pemilik.kost.edit', $kost->id_kost)
            ->with('success', 'Data kost berhasil disimpan (Menunggu Verifikasi). Silakan tambahkan kamar & foto.');
    }

    public function showKost($id)
    {
        $kost = Kost::with(['fotos', 'kamars'])
            ->where('id_pemilik', auth()->id())
            ->findOrFail($id);
        return view('pemilik.kost_detail', compact('kost'));
    }

    public function editKost($id)
    {
        $kost = Kost::with(['kamars.fasilitas', 'fotos', 'fasilitas'])
            ->where('id_pemilik', auth()->id())
            ->findOrFail($id);
        $fasilitasList = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('pemilik.kost_form', compact('kost', 'fasilitasList'));
    }

    public function updateKost(Request $request, $id)
    {
        $kost = Kost::where('id_pemilik', auth()->id())->findOrFail($id);

        $data = $request->validate([
            'nama_kost' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'tipe_kost' => ['required', 'in:Putra,Putri,Campur'],
            'aturan' => ['nullable', 'string'],
            'no_whatsapp' => ['required', 'string', 'max:30'],
            'link_google_maps' => ['nullable', 'url', 'max:500'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id_fasilitas'],
        ]);

        $kost->update([
            'nama_kost' => $data['nama_kost'],
            'alamat' => $data['alamat'],
            'kecamatan' => $data['kecamatan'],
            'deskripsi' => $data['deskripsi'],
            'tipe_kost' => $data['tipe_kost'],
            'aturan' => $data['aturan'] ?? null,
            'no_whatsapp' => $data['no_whatsapp'],
            'link_google_maps' => $data['link_google_maps'] ?? null,
            'status_verifikasi' => $kost->status_verifikasi === 'Perlu Perbaikan' ? 'Menunggu Verifikasi' : $kost->status_verifikasi,
        ]);

        $kost->fasilitas()->sync($data['fasilitas'] ?? []);

        return back()->with('success', 'Data kost berhasil diperbarui.');
    }

    public function toggleTayang($id)
    {
        $kost = Kost::where('id_pemilik', auth()->id())->findOrFail($id);
        if ($kost->status_verifikasi !== 'Terverifikasi') {
            return back()->withErrors(['kost' => 'Kost belum terverifikasi oleh Admin.']);
        }
        $kost->update([
            'status_tayang' => $kost->status_tayang === 'Tayang' ? 'Nonaktif' : 'Tayang',
        ]);

        return back()->with('success', 'Status tayang kost diperbarui.');
    }

    public function storeKamar(Request $request, $id_kost)
    {
        $kost = Kost::where('id_pemilik', auth()->id())->findOrFail($id_kost);

        $data = $request->validate([
            'tipe_kamar' => ['required', 'string', 'max:255'],
            'ukuran_kamar' => ['required', 'string', 'max:50'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'deskripsi_singkat' => ['required', 'string', 'max:500'],
            'jumlah_kamar' => ['required', 'integer', 'min:1'],
            'fasilitas_kamar' => ['nullable', 'array'],
            'fasilitas_kamar.*' => ['integer', 'exists:fasilitas,id_fasilitas'],
        ]);

        $kamar = Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => $data['tipe_kamar'],
            'ukuran_kamar' => $data['ukuran_kamar'],
            'harga_sewa' => $data['harga_sewa'],
            'deskripsi_singkat' => $data['deskripsi_singkat'],
            'jumlah_kamar' => $data['jumlah_kamar'],
            'jumlah_tersedia' => $data['jumlah_kamar'],
            'waktu_pembaruan' => now(),
        ]);

        $kamar->fasilitas()->sync($data['fasilitas_kamar'] ?? []);

        return back()->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function updateKamar(Request $request, $id_kamar)
    {
        $kamar = Kamar::whereHas('kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
            ->findOrFail($id_kamar);

        $data = $request->validate([
            'jumlah_tersedia' => ['required', 'integer', 'min:0', 'max:' . $kamar->jumlah_kamar],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
        ]);

        $kamar->update([
            'jumlah_tersedia' => $data['jumlah_tersedia'],
            'harga_sewa' => $data['harga_sewa'],
            'waktu_pembaruan' => now(),
        ]);

        return back()->with('success', 'Ketersediaan & harga kamar diperbarui.');
    }

    public function destroyKamar($id_kamar)
    {
        $kamar = Kamar::whereHas('kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
            ->findOrFail($id_kamar);

        if ($kamar->bookings()->exists()) {
            return back()->withErrors(['kamar' => 'Kamar tidak dapat dihapus karena memiliki riwayat booking.']);
        }

        $kamar->delete();

        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    public function storeFoto(Request $request, $id_kost)
    {
        $kost = Kost::where('id_pemilik', auth()->id())->findOrFail($id_kost);

        $data = $request->validate([
            'foto' => ['required', 'image', 'max:4096'],
            'jenis_foto' => ['required', 'in:utama,kost,kamar'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $photoStorage = app(KostPhotoStorage::class);
        try {
            $reference = $photoStorage->upload($request->file('foto'), $kost->id_kost);
        } catch (ApiError|ConfigurationException|GuzzleException|InvalidArgumentException|RuntimeException $exception) {
            report($exception);

            return back()->withErrors(['foto' => 'Foto gagal diunggah. Periksa konfigurasi penyimpanan dan coba lagi.']);
        }

        Foto::create([
            'id_kost' => $kost->id_kost,
            'jenis_foto' => $data['jenis_foto'],
            'nama_file' => $reference,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function destroyFoto($id_foto)
    {
        $foto = Foto::whereHas('kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
            ->findOrFail($id_foto);

        if (str_starts_with($foto->nama_file, 'cloudinary://')) {
            try {
                app(KostPhotoStorage::class)->delete($foto->nama_file);
            } catch (ApiError|ConfigurationException|GuzzleException|InvalidArgumentException|RuntimeException $exception) {
                report($exception);

                return back()->withErrors(['foto' => 'Foto gagal dihapus dari penyimpanan. Coba lagi.']);
            }
        } elseif (!str_starts_with($foto->nama_file, 'http')) {
            Storage::disk('public')->delete($foto->nama_file);
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function bookings()
    {
        $bookings = Booking::with(['kamar.kost', 'mahasiswa'])
            ->whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
            ->orderByDesc('waktu_booking')
            ->get();

        return view('pemilik.bookings', compact('bookings'));
    }

    public function bookingDetail($id)
    {
        $booking = Booking::with(['kamar.kost.fotos', 'mahasiswa'])
            ->whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
            ->findOrFail($id);

        return view('pemilik.booking_detail', compact('booking'));
    }

    public function terimaBooking($id)
    {
        return DB::transaction(function () use ($id) {
            $booking = Booking::whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
                ->lockForUpdate()
                ->findOrFail($id);

            if ($booking->status_booking !== 'Menunggu Konfirmasi') {
                return back()->withErrors(['booking' => 'Booking sudah diproses sebelumnya.']);
            }

            $kamar = Kamar::where('id_kamar', $booking->id_kamar)->lockForUpdate()->first();

            if (!$kamar || $kamar->jumlah_tersedia <= 0) {
                return back()->withErrors(['booking' => 'Gagal menerima booking: stok kamar sudah habis (0).']);
            }

            $kamar->decrement('jumlah_tersedia');
            $kamar->update(['waktu_pembaruan' => now()]);
            $booking->update(['status_booking' => 'Dikonfirmasi']);

            return back()->with('success', 'Booking diterima! Stok kamar tersedia berkurang 1.');
        });
    }

    public function tolakBooking($id)
    {
        return DB::transaction(function () use ($id) {
            $booking = Booking::whereHas('kamar.kost', fn ($q) => $q->where('id_pemilik', auth()->id()))
                ->lockForUpdate()
                ->findOrFail($id);

            if ($booking->status_booking !== 'Menunggu Konfirmasi') {
                return back()->withErrors(['booking' => 'Booking sudah diproses sebelumnya.']);
            }

            $booking->update(['status_booking' => 'Ditolak']);

            return back()->with('success', 'Booking ditolak. Stok kamar tidak berubah.');
        });
    }
}
