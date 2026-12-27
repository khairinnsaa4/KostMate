<?php

namespace Tests\Feature;

use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicKostLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_kost_location_map_is_shown_even_when_kost_has_no_rooms(): void
    {
        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => 'pemilik@example.test',
            'no_hp' => '081234567890',
            'password_hash' => 'test-password',
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $kost = Kost::create([
            'id_pemilik' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Tanpa Kamar',
            'alamat' => 'Jalan Test',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost untuk pengujian.',
            'tipe_kost' => 'Putra',
            'no_whatsapp' => $pemilik->no_hp,
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);

        $this->get(route('kost.show', $kost->id_kost))
            ->assertOk()
            ->assertSee('Peta lokasi Kost Tanpa Kamar')
            ->assertSee('maps.google.com/maps', false);
    }
}
