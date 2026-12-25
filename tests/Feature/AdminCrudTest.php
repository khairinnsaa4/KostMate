<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_kost_detail_displays_room_data_from_the_kamar_columns(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Test',
            'email' => 'admin@example.test',
            'no_hp' => '081234567890',
            'password_hash' => 'test-password',
            'peran' => 'admin',
            'status_akun' => 'aktif',
        ]);
        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => 'pemilik@example.test',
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
        Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => 'Reguler AC',
            'harga_sewa' => 1250000,
            'jumlah_kamar' => 3,
            'jumlah_tersedia' => 2,
        ]);

        $this->get(route('kost.show', $kost->id_kost))
            ->assertOk()
            ->assertSee('href="'.route('kost.cari').'"', false);

        $this->actingAs($admin)
            ->get(route('admin.kost.detail', $kost->id_kost))
            ->assertOk()
            ->assertSee('Reguler AC')
            ->assertSee('Rp 1.250.000')
            ->assertSee('2 kamar')
            ->assertDontSee('Buka di Verifikasi Kost');

        $kost->update(['status_verifikasi' => 'Menunggu Verifikasi']);

        $this->actingAs($admin)
            ->get(route('admin.kost.detail', $kost->id_kost))
            ->assertOk()
            ->assertSee('Buka di Verifikasi Kost');
    }
}
