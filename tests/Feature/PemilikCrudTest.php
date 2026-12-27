<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemilikCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_room_with_booking_history_cannot_be_deleted(): void
    {
        [$pemilik, $kost, $kamar] = $this->createKostWithRoom();
        $mahasiswa = Pengguna::create([
            'nama' => 'Mahasiswa Test',
            'email' => 'mahasiswa@example.test',
            'no_hp' => '081234567890',
            'password_hash' => 'test-password',
            'peran' => 'mahasiswa',
            'status_akun' => 'aktif',
        ]);
        $booking = Booking::create([
            'id_mahasiswa' => $mahasiswa->id_pengguna,
            'id_kamar' => $kamar->id_kamar,
            'waktu_booking' => now(),
            'tanggal_masuk' => now()->addDay(),
            'durasi_sewa' => '6 bulan',
            'nama_penyewa' => $mahasiswa->nama,
            'no_hp_penyewa' => $mahasiswa->no_hp,
            'status_booking' => 'Dikonfirmasi',
        ]);

        $this->actingAs($pemilik)
            ->from(route('pemilik.kamar'))
            ->delete(route('pemilik.kamar.destroy', $kamar->id_kamar))
            ->assertRedirect(route('pemilik.kamar'))
            ->assertSessionHasErrors('kamar');

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar]);
        $this->assertDatabaseHas('booking', ['id_booking' => $booking->id_booking]);
    }

    public function test_owner_cannot_delete_another_owners_room(): void
    {
        [, , $kamar] = $this->createKostWithRoom();
        $otherPemilik = Pengguna::create([
            'nama' => 'Pemilik Lain',
            'email' => 'pemilik-lain@example.test',
            'no_hp' => '081211112222',
            'password_hash' => 'test-password',
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($otherPemilik)
            ->delete(route('pemilik.kamar.destroy', $kamar->id_kamar))
            ->assertNotFound();

        $this->assertDatabaseHas('kamar', ['id_kamar' => $kamar->id_kamar]);
    }

    public function test_kost_creation_rejects_unknown_facility_ids_without_creating_data(): void
    {
        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => 'pemilik@example.test',
            'no_hp' => '081298765432',
            'password_hash' => 'test-password',
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.create'))
            ->post(route('pemilik.kost.store'), [
                'nama_kost' => 'Kost Test',
                'alamat' => 'Jalan Test',
                'kecamatan' => 'Banda Sakti',
                'deskripsi' => 'Kost untuk pengujian.',
                'tipe_kost' => 'Putra',
                'no_whatsapp' => '081234567890',
                'fasilitas' => [999999],
            ])
            ->assertRedirect(route('pemilik.kost.create'))
            ->assertSessionHasErrors('fasilitas.0');

        $this->assertDatabaseMissing('kost', ['nama_kost' => 'Kost Test']);
    }

    public function test_kost_update_rejects_unknown_facility_ids_without_changing_data(): void
    {
        [$pemilik, $kost] = $this->createKostWithRoom();

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->put(route('pemilik.kost.update', $kost->id_kost), [
                'nama_kost' => 'Nama Baru',
                'alamat' => 'Alamat Baru',
                'kecamatan' => 'Banda Sakti',
                'deskripsi' => 'Deskripsi baru.',
                'tipe_kost' => 'Putri',
                'no_whatsapp' => '081234567890',
                'fasilitas' => [999999],
            ])
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHasErrors('fasilitas.0');

        $this->assertDatabaseHas('kost', [
            'id_kost' => $kost->id_kost,
            'nama_kost' => 'Kost Test',
        ]);
    }

    public function test_room_creation_rejects_unknown_facility_ids_without_creating_a_room(): void
    {
        [$pemilik, $kost] = $this->createKostWithRoom();

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->post(route('pemilik.kamar.store', $kost->id_kost), [
                'tipe_kamar' => 'Deluxe',
                'ukuran_kamar' => '12 m²',
                'harga_sewa' => 1500000,
                'deskripsi_singkat' => 'Kamar nyaman dengan cahaya alami.',
                'jumlah_kamar' => 2,
                'fasilitas_kamar' => [999999],
            ])
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHasErrors('fasilitas_kamar.0');

        $this->assertDatabaseCount('kamar', 1);
    }

    public function test_owner_can_create_a_room_with_size_description_and_facilities(): void
    {
        [$pemilik, $kost] = $this->createKostWithRoom();
        $ac = Fasilitas::create(['nama_fasilitas' => 'AC']);
        $mejaBelajar = Fasilitas::create(['nama_fasilitas' => 'Meja Belajar']);

        $this->actingAs($pemilik)
            ->get(route('pemilik.kost.edit', $kost->id_kost))
            ->assertOk()
            ->assertSee('Nama tipe kamar')
            ->assertSee('Ukuran kamar')
            ->assertSee('Deskripsi singkat')
            ->assertSee('Fasilitas kamar')
            ->assertSee('Simpan Kamar');

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->post(route('pemilik.kamar.store', $kost->id_kost), [
                'tipe_kamar' => 'Deluxe',
                'ukuran_kamar' => '12 m²',
                'harga_sewa' => 1500000,
                'deskripsi_singkat' => 'Kamar nyaman dengan cahaya alami.',
                'jumlah_kamar' => 3,
                'fasilitas_kamar' => [$ac->id_fasilitas, $mejaBelajar->id_fasilitas],
            ])
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHas('success', 'Kamar berhasil ditambahkan.');

        $kamar = Kamar::where('id_kost', $kost->id_kost)->where('tipe_kamar', 'Deluxe')->firstOrFail();

        $this->assertDatabaseHas('kamar', [
            'id_kamar' => $kamar->id_kamar,
            'ukuran_kamar' => '12 m²',
            'harga_sewa' => 1500000,
            'deskripsi_singkat' => 'Kamar nyaman dengan cahaya alami.',
            'jumlah_kamar' => 3,
            'jumlah_tersedia' => 3,
        ]);
        $this->assertEqualsCanonicalizing(
            [$ac->id_fasilitas, $mejaBelajar->id_fasilitas],
            $kamar->fasilitas->pluck('id_fasilitas')->all(),
        );

        $this->get(route('kost.show', $kost->id_kost))
            ->assertOk()
            ->assertSee('12 m²')
            ->assertSee('Kamar nyaman dengan cahaya alami.')
            ->assertSee('Meja Belajar');
    }

    private function createKostWithRoom(): array
    {
        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => 'pemilik-' . uniqid() . '@example.test',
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

        return [$pemilik, $kost, $kamar];
    }
}
