<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_register_and_is_redirected_to_the_owner_dashboard(): void
    {
        $response = $this->post(route('register.post'), [
            'nama' => 'Pemilik Baru',
            'email' => 'pemilik-baru@example.test',
            'no_hp' => '081234567890',
            'password' => 'password',
            'password_confirmation' => 'password',
            'peran' => 'pemilik',
        ]);

        $user = Pengguna::where('email', 'pemilik-baru@example.test')->firstOrFail();

        $this->assertSame('pemilik', $user->peran);
        $this->assertTrue(Hash::check('password', $user->password_hash));
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('pemilik.dashboard'));
    }

    public function test_registration_does_not_allow_admin_role_assignment(): void
    {
        $this->from(route('register'))
            ->post(route('register.post'), [
                'nama' => 'Admin Baru',
                'email' => 'admin-baru@example.test',
                'no_hp' => '081234567890',
                'password' => 'password',
                'password_confirmation' => 'password',
                'peran' => 'admin',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('peran');

        $this->assertDatabaseMissing('pengguna', ['email' => 'admin-baru@example.test']);
    }

    public function test_booking_login_displays_the_selected_room_context(): void
    {
        $pemilik = Pengguna::create([
            'nama' => 'Pemilik Test',
            'email' => 'pemilik@example.test',
            'no_hp' => '081298765432',
            'password_hash' => Hash::make('password'),
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $kost = Kost::create([
            'id_pemilik' => $pemilik->id_pengguna,
            'nama_kost' => 'Kost Aurora',
            'alamat' => 'Jalan Test',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost untuk pengujian.',
            'tipe_kost' => 'Putri',
            'no_whatsapp' => $pemilik->no_hp,
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);

        $kamar = Kamar::create([
            'id_kost' => $kost->id_kost,
            'tipe_kamar' => 'Kamar Standar',
            'harga_sewa' => 1000000,
            'jumlah_kamar' => 2,
            'jumlah_tersedia' => 1,
        ]);

        $this->get(route('mahasiswa.booking.create', $kamar->id_kamar))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk untuk melanjutkan booking')
            ->assertSee('Kost Aurora')
            ->assertSee('Kamar Standar');
    }
}
