<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Favorit;
use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FigmaFlowAlignmentTest extends TestCase
{
    use RefreshDatabase;

    private function createKostWithKamar(string $statusVerifikasi = 'Terverifikasi', string $statusTayang = 'Tayang'): array
    {
        $pemilik = Pengguna::create([
            'nama' => 'Bu Sari',
            'email' => 'sari' . uniqid() . '@kostmate.id',
            'no_hp' => '081234567801',
            'peran' => 'pemilik',
            'password_hash' => Hash::make('password'),
            'status_akun' => 'aktif',
        ]);

        $kost = Kost::create([
            'id_pemilik' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Aurora Residence',
            'alamat' => 'Jl. Soekarno Hatta No. 18',
            'kecamatan' => 'Lowokwaru',
            'deskripsi' => 'Kost nyaman dan strategis.',
            'tipe_kost' => 'Putri',
            'no_whatsapp' => '081234567801',
            'status_verifikasi' => $statusVerifikasi,
            'status_tayang' => $statusTayang,
        ]);

        $kamar = Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => 'Kamar Standar',
            'harga_sewa' => 1200000,
            'jumlah_kamar' => 5,
            'jumlah_tersedia' => 3,
            'status_ketersediaan' => 'Tersedia',
            'waktu_pembaruan' => now(),
        ]);

        return [$pemilik, $kost, $kamar];
    }

    public function test_guest_sees_login_modal_trigger_and_register_booking_context(): void
    {
        [, $kost, $kamar] = $this->createKostWithKamar();

        $this->get(route('kost.show', $kost->id_kost))
            ->assertOk()
            ->assertSee('Masuk untuk melanjutkan')
            ->assertSee('openGuestLoginModal(' . $kamar->id_kamar . ')');

        $this->get(route('register', ['booking_kamar' => $kamar->id_kamar]))
            ->assertOk()
            ->assertSee('Buat akun mahasiswa untuk melanjutkan booking')
            ->assertSee('Kost Aurora Residence')
            ->assertSee('Kamar Standar');
    }

    public function test_authenticated_mahasiswa_sees_direct_booking_link_even_with_multiple_rooms(): void
    {
        [, $kost, $kamar1] = $this->createKostWithKamar();

        Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => 'Kamar Deluxe',
            'harga_sewa' => 1600000,
            'jumlah_kamar' => 4,
            'jumlah_tersedia' => 2,
            'status_ketersediaan' => 'Tersedia',
            'waktu_pembaruan' => now(),
        ]);

        $mahasiswa = Pengguna::create([
            'nama' => 'Rina Putri',
            'email' => 'rina_direct@kostmate.id',
            'no_hp' => '081234567890',
            'peran' => 'mahasiswa',
            'password_hash' => Hash::make('password'),
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('kost.show', $kost->id_kost))
            ->assertOk()
            ->assertSee(route('mahasiswa.booking.create', $kamar1->id_kamar))
            ->assertSee('Booking Kamar');
    }

    public function test_mahasiswa_can_toggle_and_remove_favorit(): void
    {
        [, $kost] = $this->createKostWithKamar();

        $mahasiswa = Pengguna::create([
            'nama' => 'Rina Putri',
            'email' => 'rina@kostmate.id',
            'no_hp' => '081234567890',
            'peran' => 'mahasiswa',
            'password_hash' => Hash::make('password'),
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($mahasiswa)
            ->postJson(route('mahasiswa.favorit.toggle', $kost->id_kost))
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->assertDatabaseHas('favorits', [
            'id_mahasiswa' => $mahasiswa->id_pengguna,
            'id_kost' => $kost->id_kost,
        ]);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.favorit'))
            ->assertOk()
            ->assertSee('Kost Aurora Residence');

        $this->actingAs($mahasiswa)
            ->delete(route('mahasiswa.favorit.destroy', $kost->id_kost))
            ->assertRedirect();

        $this->assertDatabaseMissing('favorits', [
            'id_mahasiswa' => $mahasiswa->id_pengguna,
            'id_kost' => $kost->id_kost,
        ]);
    }

    public function test_mahasiswa_and_pemilik_can_update_password(): void
    {
        $mahasiswa = Pengguna::create([
            'nama' => 'Rina Putri',
            'email' => 'rina2@kostmate.id',
            'no_hp' => '081234567890',
            'peran' => 'mahasiswa',
            'password_hash' => Hash::make('password123'),
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($mahasiswa)
            ->put(route('mahasiswa.profil.password'), [
                'current_password' => 'wrongpass',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($mahasiswa)
            ->put(route('mahasiswa.profil.password'), [
                'current_password' => 'password123',
                'password' => 'newpass123',
                'password_confirmation' => 'newpass123',
            ])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newpass123', $mahasiswa->fresh()->password_hash));
    }

    public function test_pemilik_can_view_booking_detail(): void
    {
        [$pemilik, , $kamar] = $this->createKostWithKamar();

        $mahasiswa = Pengguna::create([
            'nama' => 'Rina Putri',
            'email' => 'rina3@kostmate.id',
            'no_hp' => '081234567890',
            'peran' => 'mahasiswa',
            'password_hash' => Hash::make('password'),
            'status_akun' => 'aktif',
        ]);

        $booking = Booking::create([
            'id_mahasiswa' => $mahasiswa->id_pengguna,
            'id_kamar' => $kamar->id_kamar,
            'waktu_booking' => now(),
            'tanggal_masuk' => now()->addDays(5)->toDateString(),
            'durasi_sewa' => '6 bulan',
            'nama_penyewa' => 'Rina Putri',
            'no_hp_penyewa' => '081234567890',
            'status_booking' => 'Menunggu Konfirmasi',
        ]);

        $this->actingAs($pemilik)
            ->get(route('pemilik.booking.show', $booking->id_booking))
            ->assertOk()
            ->assertSee('Detail Booking')
            ->assertSee('Rina Putri')
            ->assertSee('Hubungi Penyewa');
    }

    public function test_admin_can_view_verified_tab_and_revoke_verification(): void
    {
        [, $kost] = $this->createKostWithKamar('Terverifikasi', 'Tayang');

        $admin = Pengguna::create([
            'nama' => 'Admin KostMate',
            'email' => 'admin@kostmate.id',
            'no_hp' => '081200000000',
            'peran' => 'admin',
            'password_hash' => Hash::make('password'),
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.verifikasi', ['status' => 'Terverifikasi']))
            ->assertOk()
            ->assertSee('Cabut Verifikasi')
            ->assertSee('Kost Aurora Residence');

        $this->actingAs($admin)
            ->post(route('admin.kost.kembalikan', $kost->id_kost), [
                'catatan_admin' => 'Data alamat tidak sesuai hasil pengecekan lapangan.',
                'redirect_status' => 'Terverifikasi',
            ])
            ->assertRedirect(route('admin.verifikasi', ['status' => 'Terverifikasi']));

        $kost->refresh();
        $this->assertSame('Perlu Perbaikan', $kost->status_verifikasi);
        $this->assertSame('Nonaktif', $kost->status_tayang);
        $this->assertSame('Data alamat tidak sesuai hasil pengecekan lapangan.', $kost->catatan_admin);
    }
}
