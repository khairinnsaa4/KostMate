<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('no_hp', 30);
            $table->string('password_hash');
            $table->enum('peran', ['mahasiswa', 'pemilik', 'admin'])->default('mahasiswa');
            $table->enum('status_akun', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kost', function (Blueprint $table) {
            $table->id('id_kost');
            $table->foreignId('id_pemilik')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->string('nama_kost');
            $table->string('alamat');
            $table->string('kecamatan');
            $table->text('deskripsi');
            $table->enum('tipe_kost', ['Putra', 'Putri', 'Campur']);
            $table->text('aturan')->nullable();
            $table->string('no_whatsapp', 30);
            $table->string('link_google_maps', 500)->nullable();
            $table->enum('status_verifikasi', ['Menunggu Verifikasi', 'Terverifikasi', 'Perlu Perbaikan'])
                ->default('Menunggu Verifikasi');
            $table->text('catatan_admin')->nullable();
            $table->enum('status_tayang', ['Tayang', 'Nonaktif'])->default('Nonaktif');
            $table->timestamps();
        });

        Schema::create('kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->foreignId('id_kost')->constrained('kost', 'id_kost')->cascadeOnDelete();
            $table->string('tipe_kamar');
            $table->decimal('harga_sewa', 12, 2);
            $table->integer('jumlah_kamar')->default(1);
            $table->integer('jumlah_tersedia')->default(1);
            $table->timestamp('waktu_pembaruan')->nullable();
            $table->timestamps();
        });

        Schema::create('foto', function (Blueprint $table) {
            $table->id('id_foto');
            $table->foreignId('id_kost')->constrained('kost', 'id_kost')->cascadeOnDelete();
            $table->foreignId('id_kamar')->nullable()->constrained('kamar', 'id_kamar')->nullOnDelete();
            $table->string('jenis_foto', 50)->default('kost'); // utama, kost, kamar
            $table->string('nama_file');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id('id_fasilitas');
            $table->string('nama_fasilitas')->unique();
            $table->timestamps();
        });

        Schema::create('kost_fasilitas', function (Blueprint $table) {
            $table->foreignId('id_kost')->constrained('kost', 'id_kost')->cascadeOnDelete();
            $table->foreignId('id_fasilitas')->constrained('fasilitas', 'id_fasilitas')->cascadeOnDelete();
            $table->primary(['id_kost', 'id_fasilitas']);
        });

        Schema::create('kamar_fasilitas', function (Blueprint $table) {
            $table->foreignId('id_kamar')->constrained('kamar', 'id_kamar')->cascadeOnDelete();
            $table->foreignId('id_fasilitas')->constrained('fasilitas', 'id_fasilitas')->cascadeOnDelete();
            $table->primary(['id_kamar', 'id_fasilitas']);
        });

        Schema::create('booking', function (Blueprint $table) {
            $table->id('id_booking');
            $table->foreignId('id_mahasiswa')->constrained('pengguna', 'id_pengguna')->cascadeOnDelete();
            $table->foreignId('id_kamar')->constrained('kamar', 'id_kamar')->cascadeOnDelete();
            $table->dateTime('waktu_booking');
            $table->date('tanggal_masuk');
            $table->string('durasi_sewa', 50);
            $table->string('nama_penyewa');
            $table->string('no_hp_penyewa', 30);
            $table->enum('status_booking', ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Ditolak', 'Dibatalkan'])
                ->default('Menunggu Konfirmasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
        Schema::dropIfExists('kamar_fasilitas');
        Schema::dropIfExists('kost_fasilitas');
        Schema::dropIfExists('fasilitas');
        Schema::dropIfExists('foto');
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('kost');
        Schema::dropIfExists('pengguna');
    }
};
