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
            'nama_kost' => 'Kos Putra Pak Jakfar',
            'alamat' => 'Jl. Medan - Banda Aceh, Blang Pulo (dekat Kampus Unimal Bukit Indah)',
            'kecamatan' => 'Muara Satu',
            'deskripsi' => 'Kost putra bersih, tenang, dan strategis dekat Kampus Universitas Malikussaleh (Unimal) Bukit Indah. Akses mudah dengan area parkir motor luas dan suasana kondusif untuk belajar.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Dilarang membawa hewan peliharaan.\n3. Jam malam tamu hingga pukul 22.00 WIB.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kos+Putra+Pak+Jakfar+Bukit+Indah+Lhokseumawe',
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
            'keterangan' => 'Tampak depan kamar utama Kos Putra Pak Jakfar',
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
            'harga_sewa' => 1100000,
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
            'tipe_kamar' => 'Standar Kipas Angin',
            'harga_sewa' => 650000,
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
            'nama_kost' => 'Kost Putri Pase 73',
            'alamat' => 'Jl. Darussalam No. 70A, Hagu Selatan',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost khusus putri yang nyaman, aman, dan strategis di Hagu Selatan, Banda Sakti, Kota Lhokseumawe. Berdekatan dengan STIKES Muhammadiyah Lhokseumawe, Akademi Keperawatan Kesdam Iskandar Muda, dan pusat kota.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi/karyawati.\n2. Dilarang merokok di area kost.\n3. Menjaga ketenangan setelah pukul 22.00 WIB.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Putri+Pase+73+Jl+Darussalam+Lhokseumawe',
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
            'keterangan' => 'Kamar Kost Putri Pase 73',
        ]);
        $kamar2a = Kamar::create([
            'id_kost' => $kost2->id_kost,
            'tipe_kamar' => 'Suite Putri AC',
            'harga_sewa' => 950000,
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
            'nama_kost' => 'In de Cost 78',
            'alamat' => 'Jl. RRI, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost nyaman di kawasan Jl. RRI, Lhokseumawe. Dekat fasilitas umum, pusat kuliner, dan akses transportasi kota. Parkir motor luas, listrik sudah termasuk, dan suasana tenang.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Tamu lawan jenis dilarang masuk kamar.\n2. Wajib menjaga kebersihan bersama.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=In+de+Cost+78+Jl+RRI+Lhokseumawe',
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
            'keterangan' => 'Tampak kamar In de Cost 78',
        ]);
        Kamar::create([
            'id_kost' => $kost3->id_kost,
            'tipe_kamar' => 'Reguler Putra',
            'harga_sewa' => 550000,
            'jumlah_kamar' => 15,
            'jumlah_tersedia' => 5,
            'waktu_pembaruan' => now(),
        ]);

        $kost5 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost The Majestic Homestay',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Homestay dan kost eksklusif di pusat Banda Sakti, Lhokseumawe. Fasilitas lengkap dengan AC, WiFi kencang, air panas, dan area parkir mobil maupun motor.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Wajib menjaga kebersihan dan ketenangan.\n2. Tamu lawan jenis dilarang masuk kamar.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+The+Majestic+Homestay+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost5->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Parkir Mobil'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Air Panas'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost5->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost The Majestic Homestay',
        ]);
        $kamar5a = Kamar::create([
            'id_kost' => $kost5->id_kost,
            'tipe_kamar' => 'Executive AC',
            'harga_sewa' => 1500000,
            'jumlah_kamar' => 6,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);
        $kamar5a->fasilitas()->attach([
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Air Panas'],
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);

        $kost6 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Maharaja',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost khusus putri dengan lingkungan aman dan nyaman di Banda Sakti. Dekat pusat kuliner, minimarket, dan kampus di Kota Lhokseumawe.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi/karyawati.\n2. Jam malam tamu hingga pukul 22.00 WIB.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Maharaja+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost6->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['Mesin Cuci'],
            $fasilitasMap['Kasur & Lemari'],
        ]);
        Foto::create([
            'id_kost' => $kost6->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1616594039964-ae9021a400a0?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Maharaja',
        ]);
        Kamar::create([
            'id_kost' => $kost6->id_kost,
            'tipe_kamar' => 'Tipe A AC',
            'harga_sewa' => 1050000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        $kost7 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Nafisah Green',
            'alamat' => 'Jl. PNKA, Blang Pulo',
            'kecamatan' => 'Muara Satu',
            'deskripsi' => 'Kost putra asri dekat Kampus Universitas Malikussaleh (Unimal) Bukit Indah. Harga terjangkau dengan listrik sudah termasuk dan parkir motor aman.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Dilarang merokok di dalam kamar.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Nafisah+Green+Blang+Pulo+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost7->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Listrik Termasuk'],
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);
        Foto::create([
            'id_kost' => $kost7->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Nafisah Green',
        ]);
        Kamar::create([
            'id_kost' => $kost7->id_kost,
            'tipe_kamar' => 'Reguler Kipas',
            'harga_sewa' => 500000,
            'jumlah_kamar' => 12,
            'jumlah_tersedia' => 4,
            'waktu_pembaruan' => now(),
        ]);

        $kost8 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Indah',
            'alamat' => 'Jl. Cot Indah, Muara Satu',
            'kecamatan' => 'Muara Satu',
            'deskripsi' => 'Kost khusus putri di kawasan Cot Indah, Muara Satu. Dekat area kampus Bukit Indah, kamar mandi dalam, dan tersedia dapur bersama.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi.\n2. Menjaga kebersihan dapur bersama.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Indah+Cot+Indah+Muara+Satu+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost8->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['Parkir Motor'],
        ]);
        Foto::create([
            'id_kost' => $kost8->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Indah',
        ]);
        Kamar::create([
            'id_kost' => $kost8->id_kost,
            'tipe_kamar' => 'Standar Putri',
            'harga_sewa' => 600000,
            'jumlah_kamar' => 10,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        $kost9 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Nisma Zamira',
            'alamat' => 'Kawasan Muara Dua, Kota Lhokseumawe',
            'kecamatan' => 'Muara Dua',
            'deskripsi' => 'Kost campur strategis di Kecamatan Muara Dua dekat jalan lintas utama dan pusat perkantoran. Tersedia parkir mobil dan motor yang luas.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Tamu lawan jenis dilarang masuk kamar.\n2. Menjaga ketenangan lingkungan.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Nisma+Zamira+Muara+Dua+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost9->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Parkir Mobil'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost9->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Nisma Zamira',
        ]);
        Kamar::create([
            'id_kost' => $kost9->id_kost,
            'tipe_kamar' => 'Deluxe AC',
            'harga_sewa' => 1150000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);

        $kost10 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Cundana',
            'alamat' => 'Kawasan Cunda, Muara Dua, Kota Lhokseumawe',
            'kecamatan' => 'Muara Dua',
            'deskripsi' => 'Kost khusus putri di area Cunda, Muara Dua. Dekat dengan pertokoan, angkutan kota, serta akses mudah menuju kampus Unimal dan PNL.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi/karyawati.\n2. Wajib menjaga kebersihan area bersama.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Cundana+Cunda+Muara+Dua+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost10->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['Mesin Cuci'],
            $fasilitasMap['Listrik Termasuk'],
        ]);
        Foto::create([
            'id_kost' => $kost10->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1540518614846-7eded433c457?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Cundana',
        ]);
        Kamar::create([
            'id_kost' => $kost10->id_kost,
            'tipe_kamar' => 'Standar Putri',
            'harga_sewa' => 700000,
            'jumlah_kamar' => 10,
            'jumlah_tersedia' => 4,
            'waktu_pembaruan' => now(),
        ]);

        $kost11 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Guest House 343',
            'alamat' => 'Kawasan Muara Dua, Kota Lhokseumawe',
            'kecamatan' => 'Muara Dua',
            'deskripsi' => 'Kost putri bergaya guest house di Muara Dua dengan fasilitas kamar mandi dalam, AC, air panas, dan keamanan CCTV 24 jam.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus putri.\n2. Dilarang membawa hewan peliharaan.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Guest+House+343+Muara+Dua+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost11->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Air Panas'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost11->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Guest House 343',
        ]);
        Kamar::create([
            'id_kost' => $kost11->id_kost,
            'tipe_kamar' => 'Suite AC',
            'harga_sewa' => 1250000,
            'jumlah_kamar' => 6,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);

        $kost12 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Putera Blang Mangat',
            'alamat' => 'Kawasan Blang Mangat, Kota Lhokseumawe',
            'kecamatan' => 'Blang Mangat',
            'deskripsi' => 'Kost khusus putra yang tenang dan ekonomis di Kecamatan Blang Mangat. Dekat akses ke kawasan kampus IAIN Lhokseumawe dan jalur menuju Unimal Reuleut.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Menjaga ketenangan setelah pukul 22.00 WIB.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Putera+Blang+Mangat+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost12->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Listrik Termasuk'],
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);
        Foto::create([
            'id_kost' => $kost12->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Putera Blang Mangat',
        ]);
        Kamar::create([
            'id_kost' => $kost12->id_kost,
            'tipe_kamar' => 'Ekonomis Putra',
            'harga_sewa' => 450000,
            'jumlah_kamar' => 14,
            'jumlah_tersedia' => 6,
            'waktu_pembaruan' => now(),
        ]);

        $kost13 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Mikaila',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost khusus putra yang nyaman dan bersih di pusat Kota Lhokseumawe (Banda Sakti). Dekat pertokoan dan akses mudah ke kampus.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Wajib menjaga kebersihan bersama.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Mikaila+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost13->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Kasur & Lemari'],
            $fasilitasMap['Meja Belajar'],
        ]);
        Foto::create([
            'id_kost' => $kost13->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1505693314120-0d443867891c?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Mikaila',
        ]);
        Kamar::create([
            'id_kost' => $kost13->id_kost,
            'tipe_kamar' => 'Reguler Putra',
            'harga_sewa' => 550000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        $kost14 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Al Abfa VVIP',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost eksklusif VVIP di pusat Kota Lhokseumawe dengan fasilitas lengkap, AC, kamar mandi dalam, air panas, dan area parkir luas.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Tamu lawan jenis dilarang masuk kamar.\n2. Menjaga ketenangan lingkungan.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Al+Abfa+VVIP+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost14->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Air Panas'],
            $fasilitasMap['Parkir Mobil'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost14->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Al Abfa VVIP',
        ]);
        Kamar::create([
            'id_kost' => $kost14->id_kost,
            'tipe_kamar' => 'VVIP AC',
            'harga_sewa' => 1600000,
            'jumlah_kamar' => 5,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);

        $kost15 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Ezy Family House',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Hunian kost bergaya rumah keluarga yang hangat dan aman di Banda Sakti, Kota Lhokseumawe. Dilengkapi dapur bersama dan mesin cuci.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Menjaga kebersihan dapur bersama.\n2. Jam malam tamu pukul 22.00 WIB.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Ezy+Family+House+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost15->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['Mesin Cuci'],
            $fasilitasMap['Parkir Motor'],
        ]);
        Foto::create([
            'id_kost' => $kost15->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Ezy Family House',
        ]);
        Kamar::create([
            'id_kost' => $kost15->id_kost,
            'tipe_kamar' => 'Family AC',
            'harga_sewa' => 1100000,
            'jumlah_kamar' => 6,
            'jumlah_tersedia' => 2,
            'waktu_pembaruan' => now(),
        ]);

        $kost16 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost ASOS Executive',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost eksekutif modern di pusat Kota Lhokseumawe (Banda Sakti) dengan fasilitas AC, kamar mandi dalam, WiFi kencang, dan CCTV 24 jam.',
            'tipe_kost' => 'Campur',
            'aturan' => "1. Tamu lawan jenis dilarang masuk kamar.\n2. Dilarang merokok di dalam kamar.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+ASOS+Executive+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost16->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['AC'],
            $fasilitasMap['Kamar Mandi Dalam'],
            $fasilitasMap['Parkir Mobil'],
            $fasilitasMap['CCTV 24 Jam'],
        ]);
        Foto::create([
            'id_kost' => $kost16->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost ASOS Executive',
        ]);
        Kamar::create([
            'id_kost' => $kost16->id_kost,
            'tipe_kamar' => 'Executive AC',
            'harga_sewa' => 1400000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        $kost17 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Rumah Sewa Malikussaleh',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Rumah sewa dan kost khusus putra di kawasan Banda Sakti, Kota Lhokseumawe. Harga ramah mahasiswa dengan listrik sudah termasuk.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa/karyawan putra.\n2. Menjaga ketenangan setelah pukul 22.00 WIB.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Rumah+Sewa+Malikussaleh+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost17->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Listrik Termasuk'],
            $fasilitasMap['Dapur Bersama'],
        ]);
        Foto::create([
            'id_kost' => $kost17->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1536376072261-38c75010e6c9?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Rumah Sewa Malikussaleh',
        ]);
        Kamar::create([
            'id_kost' => $kost17->id_kost,
            'tipe_kamar' => 'Standar Putra',
            'harga_sewa' => 500000,
            'jumlah_kamar' => 10,
            'jumlah_tersedia' => 4,
            'waktu_pembaruan' => now(),
        ]);

        $kost18 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Uteunkot',
            'alamat' => 'Uteunkot, Kec. Muara Dua, Kota Lhokseumawe',
            'kecamatan' => 'Muara Dua',
            'deskripsi' => 'Kost khusus putra di kawasan Uteunkot, Muara Dua. Dekat akses jalan utama dan pusat kuliner mahasiswa.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus putra.\n2. Wajib menjaga kebersihan.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Uteunkot+Muara+Dua+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost18->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Listrik Termasuk'],
            $fasilitasMap['Kasur & Lemari'],
        ]);
        Foto::create([
            'id_kost' => $kost18->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Uteunkot',
        ]);
        Kamar::create([
            'id_kost' => $kost18->id_kost,
            'tipe_kamar' => 'Reguler Putra',
            'harga_sewa' => 520000,
            'jumlah_kamar' => 10,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        $kost19 = Kost::create([
            'id_pemilik' => $pemilik1->id_pengguna,
            'nama_kost' => 'Kost Pak Muchtar',
            'alamat' => 'Jl. PNKA, Blang Pulo',
            'kecamatan' => 'Muara Satu',
            'deskripsi' => 'Kost khusus putra dekat Kampus Unimal Bukit Indah di Blang Pulo, Muara Satu. Suasana tenang dan ekonomis.',
            'tipe_kost' => 'Putra',
            'aturan' => "1. Khusus mahasiswa putra.\n2. Dilarang membuat kebisingan.",
            'no_whatsapp' => '6281234567890',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Pak+Muchtar+Blang+Pulo+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost19->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Meja Belajar'],
            $fasilitasMap['Listrik Termasuk'],
        ]);
        Foto::create([
            'id_kost' => $kost19->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Pak Muchtar',
        ]);
        Kamar::create([
            'id_kost' => $kost19->id_kost,
            'tipe_kamar' => 'Ekonomis Putra',
            'harga_sewa' => 475000,
            'jumlah_kamar' => 12,
            'jumlah_tersedia' => 5,
            'waktu_pembaruan' => now(),
        ]);

        $kost20 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Gajah',
            'alamat' => 'Jl. Cot Indah, Muara Satu',
            'kecamatan' => 'Muara Satu',
            'deskripsi' => 'Kost khusus putri di Jl. Cot Indah, Muara Satu. Dekat area kampus Bukit Indah dengan dapur bersama dan parkir motor aman.',
            'tipe_kost' => 'Putri',
            'aturan' => "1. Khusus mahasiswi.\n2. Jam malam pukul 22.00 WIB.",
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Gajah+Cot+Indah+Muara+Satu+Lhokseumawe',
            'status_verifikasi' => 'Terverifikasi',
            'status_tayang' => 'Tayang',
        ]);
        $kost20->fasilitas()->attach([
            $fasilitasMap['WiFi Kencang'],
            $fasilitasMap['Dapur Bersama'],
            $fasilitasMap['Parkir Motor'],
            $fasilitasMap['Kamar Mandi Dalam'],
        ]);
        Foto::create([
            'id_kost' => $kost20->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Kamar Kost Gajah',
        ]);
        Kamar::create([
            'id_kost' => $kost20->id_kost,
            'tipe_kamar' => 'Standar Putri',
            'harga_sewa' => 625000,
            'jumlah_kamar' => 8,
            'jumlah_tersedia' => 3,
            'waktu_pembaruan' => now(),
        ]);

        // Kost pending verification for Admin demo
        $kost4 = Kost::create([
            'id_pemilik' => $pemilik2->id_pengguna,
            'nama_kost' => 'Kost Baiturrahman Homestay',
            'alamat' => 'Kawasan Banda Sakti, Kota Lhokseumawe',
            'kecamatan' => 'Banda Sakti',
            'deskripsi' => 'Kost bergaya homestay dengan desain bersih dan minimalis di pusat Banda Sakti, Lhokseumawe. Siap huni dengan fasilitas kamar lengkap.',
            'tipe_kost' => 'Campur',
            'aturan' => 'Dilarang membuat kebisingan.',
            'no_whatsapp' => '6281298765432',
            'link_google_maps' => 'https://www.google.com/maps/search/?api=1&query=Kost+Baiturrahman+Homestay+Banda+Sakti+Lhokseumawe',
            'status_verifikasi' => 'Menunggu Verifikasi',
            'status_tayang' => 'Nonaktif',
        ]);
        Foto::create([
            'id_kost' => $kost4->id_kost,
            'jenis_foto' => 'utama',
            'nama_file' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1000&q=80',
            'keterangan' => 'Foto kamar Kost Baiturrahman Homestay',
        ]);
        Kamar::create([
            'id_kost' => $kost4->id_kost,
            'tipe_kamar' => 'Minimalis AC',
            'harga_sewa' => 900000,
            'jumlah_kamar' => 6,
            'jumlah_tersedia' => 6,
            'waktu_pembaruan' => now(),
        ]);

        // Ensure every kost has at least 3 photos so the detail gallery is always full
        $fallbackPhotos = [
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=1000&q=80',
        ];
        foreach (Kost::with('fotos')->get() as $idx => $k) {
            $needed = 3 - $k->fotos->count();
            for ($i = 0; $i < $needed; $i++) {
                Foto::create([
                    'id_kost' => $k->id_kost,
                    'jenis_foto' => 'kost',
                    'nama_file' => $fallbackPhotos[($idx + $i + 1) % count($fallbackPhotos)],
                    'keterangan' => 'Interior dan fasilitas ' . $k->nama_kost,
                ]);
            }
        }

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
