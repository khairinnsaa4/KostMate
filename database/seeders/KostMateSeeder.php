<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Fasilitas;
use App\Models\Foto;
use App\Models\Kamar;
use App\Models\Kost;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KostMateSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin KostMate',
            'email' => 'admin@kostmate.id',
            'no_hp' => '081200000001',
            'password_hash' => Hash::make('password'),
            'peran' => 'admin',
            'status_akun' => 'aktif',
        ]);

        $pemilik1 = Pengguna::create([
            'nama' => 'Budi Santoso',
            'email' => 'pemilik@kostmate.id',
            'no_hp' => '081234567890',
            'password_hash' => Hash::make('password'),
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $pemilik2 = Pengguna::create([
            'nama' => 'Siti Rahayu',
            'email' => 'siti@kostmate.id',
            'no_hp' => '081298765432',
            'password_hash' => Hash::make('password'),
            'peran' => 'pemilik',
            'status_akun' => 'aktif',
        ]);

        $mhs1 = Pengguna::create([
            'nama' => 'Andi Pratama',
            'email' => 'mahasiswa@kostmate.id',
            'no_hp' => '085611223344',
            'password_hash' => Hash::make('password'),
            'peran' => 'mahasiswa',
            'status_akun' => 'aktif',
        ]);

        $fasilitasNames = [
            'WiFi Kencang', 'AC', 'Kamar Mandi Dalam', 'Parkir Motor', 'Parkir Mobil',
            'Dapur Bersama', 'Mesin Cuci', 'CCTV 24 Jam', 'Kasur & Lemari', 'Meja Belajar',
            'Air Panas', 'Listrik Termasuk',
        ];

        $fasilitasMap = [];
        foreach ($fasilitasNames as $name) {
            $fasilitasMap[$name] = Fasilitas::create(['nama_fasilitas' => $name])->id_fasilitas;
        }

        $kost1 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Harmoni Residence',
            'alamat' => 'Jl. Kaliurang Km 5.5, No. 18',
            'kecamatan' => 'Depok',
            'deskripsi' => 'Kost eksklusif dengan suasana tenang, bersih, dan strategis dekat kampus UGM dan UNY. Akses 24 jam dengan sistem keamanan CCTV.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Dilarang membawa hewan peliharaan.\n2. Tamu lawan jenis dilarang masuk kamar.\n3. Jam malam tamu hingga pukul 22.00 WIB.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://maps.google.com/?q=-7.7654,110.3789',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost1->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);

        Foto::create([
            'id_kost' => $kost1->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Tampak depan kamar utama Kost Harmoni Residence',
        ]);
        Foto::create([
            'id_kost' => $kost1->id_kost,
            'jenis_foto' => 'kost',
            'nama_file' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Area ruang tamu dan koridor bersih',
        ]);

        $kamar1a = Kamar::create([
            'id_kost' => $kost1->id_kost,
            'tipe_kamar' => 'Deluxe AC',
            'harga_sewa' => 1650000,
            'jumlah_kamar' => 10,
            'jumlah_tersedia' => 4,
            'waktu_pembaruan' => now(),
        ]);
        $kamar1a->fasilitas()->attach([
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);

        $kamar1b = Kamar::create([
            'id_kost' => $kost1->id_kost,
            'tipe_kamar' => 'Standar Non-AC',
            'harga_sewa' => 1100000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);
        $kamar1b->fasilitas()->attach([
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);

        $kost2 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Putri Melati Asri',
            'alamat' => 'Jl. Pogung Baru Blok C-12',
            'kecamatan' => 'Mlati',
            'deskripsi' => 'Kost khusus putri yang nyaman, aman, dan asri. Hanya 5 menit berjalan kaki ke Fakultas Teknik & Kedokteran.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi.\n2. Dilarang merokok di area kost.\n3. Menjaga ketenangan setelah pukul 22.00 WIB.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://maps.google.com/?q=-7.7612,110.3721',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost2->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Mesin Cuci'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost2->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Putri Melati Asri',
        ]);
        $kamar2a = Kamar::create([
            'id_kost' => $kost2->id_kost,
            'tipe_kamar' => 'Suite Putri AC',
            'harga_sewa' => 1450000,
            'jumlah_kamar' => 12,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);
        $kamar2a->fasilitas()->attach([
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Air Panas'],
            $fasilitasMap['Kasur & Lemari'],
        ]);

        $kost3 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Putra Mandala',
            'alamat' => 'Jl. Seturan Raya No. 45',
            'kecamatan' => 'Depok',
            'deskripsi' => 'Kost putra modern dekat area kampus dan pusat kuliner Seturan. Parkir motor luas dan aman.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Wajib menjaga kebersihan bersama.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://maps.google.com/?q=-7.7712,110.4091',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost3->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Listrik Termasuk'],
        ]);
        Foto::create([
            'id_kost' => $kost3->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Tampak kamar Kost Putra Mandala',
        ]);
        Kamar::create([
            'id_kost' => $kost3->id_kost,
            'tipe_kamar' => 'Reguler Putra',
            'harga_sewa' => 950000,
            'jumlah_kamar' => 15,
            'jumlah_tersedia' => 5,
            'waktu_pembaruan' => now(),
        ]);

        // Kost pending verification for Admin demo
        $kost4 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Paviliun Senja',
            'alamat' => 'Jl. Gejayan No. 88',
            'kecamatan' => 'Depok',
            'deskripsi' => 'Kost baru dengan desain minimalis modern, siap huni.',
            'tipe_kost' => 'Campur',
            'aturan' => 'Dilarang membuat kebisingan.',
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://maps.google.com/?q=-7.7688,110.3912',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'status_tayang' => 'Nonaktif',
        ]);
        Foto::create([
            'id_kost' => $kost4->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Foto kamar Kost Paviliun Senja',
        ]);
        Kamar::create([
            'id_kost' => $kost4->id_kost,
            'tipe_kamar' => 'Minimalis AC',
            'harga_sewa' => 1500000,
            'jumlah_kamar' => 6,
            'jumlah_tersedia' => 6,
            'waktu_pembaruan' => now(),
        ]);

        // Sample Booking
        Booking::create([
            'id_mahasiswa' => $mhs1->id_pengguna,
            'id_kamar' => $kamar1a->id_kamar,
            'waktu_booking' => now()->subDays(1),
            'tanggal_masuk' => now()->addDays(7)->toDateString(),
            'durasi_sewa' => '6 Bulan',
            'nama_penyewa' => $mhs1->nama,
            'no_hp_penyewa' => $mhs1->no_hp,
            'status_booking' => 'Menunggu Konfirmasi',
        ]);
    }
}
