<?php

namespace Tests\Feature;

use App\Models\Foto;
use App\Models\Kost;
use App\Models\Pengguna;
use App\Services\KostPhotoStorage;
use Cloudinary\Api\Exception\ApiError;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Mockery;
use Tests\TestCase;

class PemilikFotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_upload_a_photo_to_cloudinary(): void
    {
        [$pemilik, $kost] = $this->createOwnerAndKost();
        $reference = "cloudinary://demo-cloud/kostmate/kost_{$kost->id_kost}/test-image";

        $storage = Mockery::mock(KostPhotoStorage::class);
        $storage->shouldReceive('upload')
            ->once()
            ->with(Mockery::type(UploadedFile::class), $kost->id_kost)
            ->andReturn($reference);
        $this->app->instance(KostPhotoStorage::class, $storage);

        $this->actingAs($pemilik)
            ->post(route('pemilik.foto.store', $kost->id_kost), [
                'foto' => UploadedFile::fake()->image('cover.png'),
                'jenis_foto' => 'utama',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Foto berhasil diunggah.');

        $this->assertDatabaseHas('foto', [
            'id_kost' => $kost->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => $reference,
        ]);

        $this->assertSame(
            'https://res.cloudinary.com/demo-cloud/image/upload/kostmate/kost_'.$kost->id_kost.'/test-image',
            Foto::where('id_kost', $kost->id_kost)->firstOrFail()->url
        );
    }

    public function test_failed_cloudinary_upload_does_not_create_a_photo_record(): void
    {
        [$pemilik, $kost] = $this->createOwnerAndKost();

        $storage = Mockery::mock(KostPhotoStorage::class);
        $storage->shouldReceive('upload')
            ->once()
            ->andThrow(new ApiError('Cloudinary upload failed.'));
        $this->app->instance(KostPhotoStorage::class, $storage);

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->post(route('pemilik.foto.store', $kost->id_kost), [
                'foto' => UploadedFile::fake()->image('cover.png'),
                'jenis_foto' => 'utama',
            ])
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('foto', 0);
    }

    public function test_missing_cloudinary_configuration_returns_a_form_error(): void
    {
        [$pemilik, $kost] = $this->createOwnerAndKost();
        config(['services.cloudinary.url' => null]);

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->post(route('pemilik.foto.store', $kost->id_kost), [
                'foto' => UploadedFile::fake()->image('cover.png'),
                'jenis_foto' => 'utama',
            ])
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseCount('foto', 0);
    }

    public function test_owner_can_delete_a_cloudinary_photo(): void
    {
        [$pemilik, $kost] = $this->createOwnerAndKost();
        $reference = "cloudinary://demo-cloud/kostmate/kost_{$kost->id_kost}/test-image";
        $foto = Foto::create([
            'id_kost' => $kost->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => $reference,
        ]);

        $storage = Mockery::mock(KostPhotoStorage::class);
        $storage->shouldReceive('delete')->once()->with($reference);
        $this->app->instance(KostPhotoStorage::class, $storage);

        $this->actingAs($pemilik)
            ->delete(route('pemilik.foto.destroy', $foto->id_foto))
            ->assertRedirect()
            ->assertSessionHas('success', 'Foto berhasil dihapus.');

        $this->assertDatabaseMissing('foto', ['id_foto' => $foto->id_foto]);
    }

    public function test_failed_cloudinary_delete_keeps_the_photo_record(): void
    {
        [$pemilik, $kost] = $this->createOwnerAndKost();
        $reference = "cloudinary://demo-cloud/kostmate/kost_{$kost->id_kost}/test-image";
        $foto = Foto::create([
            'id_kost' => $kost->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => $reference,
        ]);

        $storage = Mockery::mock(KostPhotoStorage::class);
        $storage->shouldReceive('delete')
            ->once()
            ->with($reference)
            ->andThrow(new ApiError('Cloudinary deletion failed.'));
        $this->app->instance(KostPhotoStorage::class, $storage);

        $this->actingAs($pemilik)
            ->from(route('pemilik.kost.edit', $kost->id_kost))
            ->delete(route('pemilik.foto.destroy', $foto->id_foto))
            ->assertRedirect(route('pemilik.kost.edit', $kost->id_kost))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseHas('foto', ['id_foto' => $foto->id_foto]);
    }

    private function createOwnerAndKost(): array
    {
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

        return [$pemilik, $kost];
    }
}
