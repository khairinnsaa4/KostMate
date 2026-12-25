<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Foto;
use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaBookingDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_waiting_booking_detail_has_cancel_action_and_confirmation(): void
    {
        [$mahasiswa, $booking] = $this->createBooking('Menunggu Konfirmasi');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.booking.show', $booking->id_booking))
            ->assertOk()
            ->assertSee('Hubungi Pemilik')
            ->assertSee('Lihat Halaman Kost')
            ->assertSee('Batalkan Booking')
            ->assertSee(route('mahasiswa.booking.cancel', $booking->id_booking), false);
    }

    public function test_rejected_booking_offers_another_search_instead_of_contact_actions(): void
    {
        [$mahasiswa, $booking] = $this->createBooking('Ditolak');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.booking.show', $booking->id_booking))
            ->assertOk()
            ->assertSee('Cari Kost Lain')
            ->assertDontSee('Hubungi Pemilik')
            ->assertDontSee('Lihat Halaman Kost')
            ->assertDontSee('Batalkan Booking');
    }

    public function test_booking_detail_uses_the_existing_primary_photo(): void
    {
        [$mahasiswa, $booking, $kost] = $this->createBooking('Dikonfirmasi');
        Foto::create([
            'id_kost' => $kost->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.example.test/kost-cover.jpg',
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.booking.show', $booking->id_booking))
            ->assertOk()
            ->assertSee('Hubungi Pemilik')
            ->assertSee('Lihat Halaman Kost')
            ->assertSee('https://images.example.test/kost-cover.jpg')
            ->assertDontSee('Belum ada foto kost');
    }

    public function test_booking_history_detail_link_opens_the_full_page(): void
    {
        [$mahasiswa, $booking] = $this->createBooking('Dikonfirmasi');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.bookings'))
            ->assertOk()
            ->assertSee(route('mahasiswa.booking.show', $booking->id_booking), false)
            ->assertDontSee('bookingDetailModal');
    }

    public function test_student_cannot_open_or_submit_a_booking_for_a_non_listed_kost(): void
    {
        [$mahasiswa, $booking, $kost] = $this->createBooking('Menunggu Konfirmasi');
        $kost->update(['status_tayang' => 'Nonaktif']);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.booking.create', $booking->id_kamar))
            ->assertNotFound();

        $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.booking.store', $booking->id_kamar), [
                'tanggal_masuk' => now()->addDay()->toDateString(),
                'durasi_sewa' => '6 bulan',
                'nama_penyewa' => $mahasiswa->nama,
                'no_hp_penyewa' => $mahasiswa->no_hp,
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('booking', 1);
    }

    public function test_booking_submission_redirects_to_the_created_booking_detail(): void
    {
        [$mahasiswa, $existingBooking] = $this->createBooking('Menunggu Konfirmasi');

        $response = $this->actingAs($mahasiswa)
            ->post(route('mahasiswa.booking.store', $existingBooking->id_kamar), [
                'tanggal_masuk' => now()->addDay()->toDateString(),
                'durasi_sewa' => '3 bulan',
                'nama_penyewa' => $mahasiswa->nama,
                'no_hp_penyewa' => $mahasiswa->no_hp,
            ]);

        $booking = Booking::where('id_mahasiswa', $mahasiswa->id_pengguna)
            ->where('id_kamar', $existingBooking->id_kamar)
            ->orderByDesc('id_booking')
            ->firstOrFail();

        $response->assertRedirect(route('mahasiswa.booking.show', $booking->id_booking));

        $this->get(route('mahasiswa.booking.show', $booking->id_booking))
            ->assertOk()
            ->assertSee('Booking berhasil diajukan.')
            ->assertSee('3 bulan')
            ->assertSee('Rp 3.000.000');
    }

    private function createBooking(string $status): array
    {
        $mahasiswa = Pengguna::create([
            'nama' => 'Mahasiswa Test',
            'email' => uniqid('mahasiswa-', true).'@example.test',
            'no_hp' => '081234567890',
            'password_hash' => 'test-password',
            'peran' => 'mahasiswa',
            'status_akun' => 'aktif',
        ]);

        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => uniqid('pemilik-', true).'@example.test',
            'no_hp' => '081298765432',
            'password_hash' => 'test-password',
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $kost = Kost::create([
            'id_pemilik' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Test',
            'alamat' => 'Jalan Test',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost untuk pengujian.',
            'tipe_kost' => 'Putra',
            'no_whatsapp' => $pemilik->no_hp,
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);

        $kamar = Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => 'Reguler',
            'harga_sewa' => 1000000,
            'jumlah_kamar' => 2,
            'jumlah_tersedia' => 1,
        ]);

        $booking = Booking::create([
            'id_mahasiswa' => $mahasiswa->id_pengguna,
            'id_kamar' => $kamar->id_kamar,
            'waktu_booking' => now(),
            'tanggal_masuk' => now()->addDay(),
            'durasi_sewa' => '6 bulan',
            'nama_penyewa' => $mahasiswa->nama,
            'no_hp_penyewa' => $mahasiswa->no_hp,
            'status_booking' => $status,
        ]);

        return [$mahasiswa, $booking, $kost];
    }
}
