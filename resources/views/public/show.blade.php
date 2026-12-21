@extends('layouts.app')

@section('title', $kost->nama_kost . ' — KostMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <!-- Breadcrumb -->
    <div class="text-xs text-stone-400 mb-4">
        <a href="{{ route('home') }}" class="hover:text-earth-700">Beranda</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('home') }}" class="hover:text-earth-700">Cari Kost</a>
        <span class="mx-1.5">/</span>
        <span class="text-stone-700 font-medium">Detail Kost</span>
    </div>

    <!-- 3-Photo Asymmetric Gallery -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-8">
        <div class="md:col-span-2 h-80 sm:h-96 bg-cream-100 rounded-2xl overflow-hidden border border-cream-200">
            @if($kost->foto_utama)
                <img src="{{ $kost->foto_utama->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover">
            @endif
        </div>
        <div class="grid grid-cols-2 md:grid-cols-1 gap-3">
            @foreach($kost->fotos->where('id_foto', '!=', optional($kost->foto_utama)->id_foto)->take(2) as $foto)
                <div class="h-44 sm:h-[186px] bg-cream-100 rounded-2xl overflow-hidden border border-cream-200">
                    <img src="{{ $foto->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover">
                </div>
            @endforeach
        </div>
    </div>

    <!-- 2-Column Detail & Sticky Booking Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2 space-y-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-cream-100 border border-cream-200 text-earth-700 text-xs font-semibold">Kost {{ $kost->tipe_kost }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">&bull; {{ $kost->status_verifikasi }}</span>
                </div>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">{{ $kost->nama_kost }}</h1>
                <p class="text-sm text-stone-500 mt-1">{{ $kost->alamat }}, Kec. {{ $kost->kecamatan }}</p>
            </div>

            <div class="pt-4 border-t border-cream-200">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-2">Tentang Kost</h2>
                <p class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">{{ $kost->deskripsi }}</p>
            </div>

            @if($kost->aturan)
                <div class="pt-4 border-t border-cream-200">
                    <h2 class="font-serif text-lg font-bold text-stone-900 mb-2">Aturan Kost</h2>
                    <p class="text-sm text-stone-600 leading-relaxed whitespace-pre-line">{{ $kost->aturan }}</p>
                </div>
            @endif

            <div class="pt-4 border-t border-cream-200">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-3">Fasilitas Kost</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($kost->fasilitas as $fas)
                        <span class="px-3 py-1.5 rounded-xl bg-white border border-cream-200 text-xs font-medium text-stone-700">{{ $fas->nama_fasilitas }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Pilihan Kamar -->
            <div id="pilihan-kamar" class="pt-4 border-t border-cream-200">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-4">Pilihan Kamar</h2>
                <div class="space-y-3">
                    @foreach($kost->kamars as $kamar)
                        <div class="bg-white rounded-2xl border border-cream-200 p-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-bold text-stone-900">{{ $kamar->tipe_kamar }}</h3>
                                        @if($kamar->cekKetersediaan())
                                            <span class="text-xs font-semibold text-stone-600">Tersisa {{ $kamar->jumlah_tersedia }} kamar</span>
                                        @else
                                            <span class="text-xs font-semibold text-red-600">Kamar penuh</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-stone-500 mt-1">
                                        {{ $kamar->fasilitas->pluck('nama_fasilitas')->implode(' · ') ?: 'Fasilitas standar kamar' }}
                                    </p>
                                </div>

                                <div class="text-left sm:text-right shrink-0">
                                    <div class="text-base font-bold text-stone-900">
                                        Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-stone-400">/bulan</span>
                                    </div>
                                </div>
                            </div>

                            @if($kamar->cekKetersediaan())
                                <div class="mt-3 pt-3 border-t border-cream-100">
                                    @auth
                                        @if(auth()->user()->isMahasiswa())
                                            <form action="{{ route('mahasiswa.booking.store', $kamar->id_kamar) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 items-end">
                                                @csrf
                                                <div>
                                                    <label class="block text-[11px] text-stone-500 mb-1">Tanggal Masuk</label>
                                                    <input type="date" name="tanggal_masuk" required min="{{ date('Y-m-d') }}" class="w-full px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] text-stone-500 mb-1">Durasi</label>
                                                    <select name="durasi_sewa" class="w-full px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs bg-white">
                                                        <option value="3 bulan">3 bulan</option>
                                                        <option value="6 bulan">6 bulan</option>
                                                        <option value="12 bulan">12 bulan</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] text-stone-500 mb-1">Nama Penyewa</label>
                                                    <input type="text" name="nama_penyewa" value="{{ auth()->user()->nama }}" required class="w-full px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                                                </div>
                                                <input type="hidden" name="no_hp_penyewa" value="{{ auth()->user()->no_hp }}">
                                                <button type="submit" class="py-2 px-4 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                                    Pilih Kamar
                                                </button>
                                            </form>
                                        @else
                                            <p class="text-xs text-stone-400">Masuk sebagai Mahasiswa untuk booking.</p>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="inline-block py-2 px-4 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                            Pilih Kamar
                                        </a>
                                    @endauth
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Lokasi -->
            <div class="pt-4 border-t border-cream-200">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-3">Lokasi</h2>
                <div class="bg-white rounded-2xl border border-cream-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <strong class="text-sm text-stone-800 block">{{ $kost->alamat }}</strong>
                        <span class="text-xs text-stone-500">Kec. {{ $kost->kecamatan }}</span>
                    </div>
                    @if($kost->link_google_maps)
                        <a href="{{ $kost->link_google_maps }}" target="_blank" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100 transition">
                            Buka Google Maps
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sticky Right Card -->
        <aside class="bg-white rounded-2xl border border-cream-200 p-6 sticky top-24 space-y-4">
            <div>
                <span class="text-xs text-stone-400 block">Mulai dari</span>
                <div class="text-2xl font-bold text-stone-900">
                    Rp {{ number_format($kost->harga_terendah ?? 0, 0, ',', '.') }}
                    <span class="text-xs font-normal text-stone-400">/bulan</span>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-cream-100 text-xs text-stone-600">
                Pilih tipe kamar di sebelah kiri untuk mulai booking.
            </div>

            <a href="#pilihan-kamar" class="block w-full text-center py-3 rounded-xl bg-earth-600 text-white text-sm font-semibold hover:bg-earth-700 transition">
                Booking Kamar
            </a>

            @php
                $waNumber = preg_replace('/[^0-9]/', '', $kost->no_whatsapp);
                if (str_starts_with($waNumber, '0')) {
                    $waNumber = '62' . substr($waNumber, 1);
                }
            @endphp
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo, saya tertarik dengan ' . $kost->nama_kost . ' di KostMate.') }}"
               target="_blank"
               class="block w-full text-center py-2.5 rounded-xl border border-cream-200 text-stone-700 text-sm font-semibold hover:bg-cream-100 transition">
                Hubungi Pemilik
            </a>

            <p class="text-[11px] text-center text-stone-400">Pembayaran dilakukan langsung dengan pemilik kost.</p>
        </aside>
    </div>
</div>
@endsection
