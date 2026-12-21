@extends('layouts.app')

@section('title', 'KostMate — Temukan Hunian Nyaman untuk Cerita Barumu')

@section('content')
<!-- Hero Section -->
<section class="relative bg-stone-900 text-white">
    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80" alt="KostMate" class="absolute inset-0 w-full h-full object-cover opacity-45">
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-28">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur border border-white/25 text-xs mb-5">
            &#10022; Cari kost jadi lebih mudah
        </span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold leading-tight max-w-xl">
            Temukan Hunian Nyaman untuk <span class="text-cream-100">Cerita Barumu.</span>
        </h1>
        <p class="text-sm sm:text-base text-white/85 mt-4 max-w-lg leading-relaxed">
            Jelajahi berbagai pilihan kost dengan informasi lengkap, lokasi jelas, dan pilihan kamar sesuai kebutuhanmu.
        </p>
    </div>

    <!-- Floating Search Bar -->
    <div class="relative z-20 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mb-10">
        <form action="{{ route('kost.cari') }}" method="GET" class="bg-white rounded-2xl p-3 shadow-lg border border-cream-200 grid grid-cols-1 md:grid-cols-3 gap-3 text-stone-800">
            <div class="px-3 py-1.5 border-b md:border-b-0 md:border-r border-cream-200">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">LOKASI</label>
                <select name="kecamatan" class="w-full text-sm font-semibold text-stone-800 bg-transparent focus:outline-none mt-0.5">
                    <option value="">Pilih kecamatan</option>
                    @foreach($kecamatans as $kec)
                        <option value="{{ $kec }}">{{ $kec }}</option>
                    @endforeach
                </select>
            </div>
            <div class="px-3 py-1.5">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-stone-400">TIPE KOST</label>
                <select name="tipe_kost" class="w-full text-sm font-semibold text-stone-800 bg-transparent focus:outline-none mt-0.5">
                    <option value="">Semua tipe</option>
                    <option value="Putra">Putra</option>
                    <option value="Putri">Putri</option>
                    <option value="Campur">Campur</option>
                </select>
            </div>
            <button type="submit" class="w-full py-3 px-6 rounded-xl bg-earth-600 text-white font-semibold text-sm hover:bg-earth-700 transition">
                Cari Kost
            </button>
        </form>
    </div>
</section>

<!-- 4 Stats -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 border-b border-cream-200 pb-10">
        <div>
            <div class="font-serif text-3xl font-bold text-stone-900">240+</div>
            <div class="text-xs text-stone-500 mt-1">Kost terverifikasi</div>
        </div>
        <div>
            <div class="font-serif text-3xl font-bold text-stone-900">12</div>
            <div class="text-xs text-stone-500 mt-1">Kecamatan tersedia</div>
        </div>
        <div>
            <div class="font-serif text-3xl font-bold text-stone-900">1.800+</div>
            <div class="text-xs text-stone-500 mt-1">Pilihan kamar</div>
        </div>
        <div>
            <div class="font-serif text-3xl font-bold text-stone-900">24 jam</div>
            <div class="text-xs text-stone-500 mt-1">Hubungi pemilik via WhatsApp</div>
        </div>
    </div>
</section>

<!-- Kost Pilihan -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-earth-600">KOST PILIHAN</span>
            <h2 class="font-serif text-3xl font-bold text-stone-900 mt-1">Hunian terbaik untuk kamu</h2>
            <p class="text-sm text-stone-500 mt-1">Dikurasi dari kost terverifikasi dengan fasilitas dan lokasi terbaik.</p>
        </div>
        <a href="{{ route('kost.cari') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-cream-200 bg-white text-xs font-semibold text-stone-700 hover:bg-cream-100 transition shrink-0">
            Lihat Semua &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($kosts as $kost)
            @php $tersedia = $kost->kamars->sum('jumlah_tersedia'); @endphp
            <a href="{{ route('kost.show', $kost->id_kost) }}" class="group bg-white rounded-2xl border border-cream-200 overflow-hidden hover:shadow-md transition flex flex-col">
                <div class="relative h-52 bg-cream-100 overflow-hidden">
                    @if($kost->foto_utama)
                        <img src="{{ $kost->foto_utama->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @endif
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-stone-800 shadow-sm">
                        {{ $kost->tipe_kost }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-base font-bold text-stone-900 group-hover:text-earth-700 transition">{{ $kost->nama_kost }}</h3>
                    <p class="text-xs text-stone-500 mt-1">Kec. {{ $kost->kecamatan }}</p>
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        @foreach($kost->fasilitas->take(3) as $fas)
                            <span class="px-2.5 py-1 rounded-lg bg-cream-50 border border-cream-200 text-stone-600 text-[11px]">{{ $fas->nama_fasilitas }}</span>
                        @endforeach
                    </div>
                    <div class="mt-auto pt-4 border-t border-cream-100 flex items-center justify-between">
                        <div>
                            <span class="text-base font-bold text-stone-900">Rp {{ number_format($kost->harga_terendah ?? 0, 0, ',', '.') }}</span>
                            <span class="text-xs text-stone-400">/bulan</span>
                        </div>
                        <span class="text-xs font-semibold text-stone-700">Tersisa {{ $tersedia }} kamar</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Mengapa KostMate -->
<section class="bg-earth-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[11px] font-bold uppercase tracking-widest text-cream-200/80">MENGAPA KOSTMATE</span>
        <h2 class="font-serif text-3xl sm:text-4xl font-bold mt-1 max-w-xl">Mencari kost tanpa drama, dengan informasi yang bisa dipercaya.</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
            <div class="p-6 rounded-2xl bg-white/10 border border-white/15">
                <h3 class="text-base font-bold mb-2">Informasi Lengkap</h3>
                <p class="text-xs text-cream-100/80 leading-relaxed">Foto, fasilitas, aturan, dan pilihan kamar tampil jelas sehingga kamu bisa membandingkan tanpa menebak-nebak.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white/10 border border-white/15">
                <h3 class="text-base font-bold mb-2">Pencarian Mudah</h3>
                <p class="text-xs text-cream-100/80 leading-relaxed">Saring berdasarkan kecamatan, rentang harga, tipe putra/putri, dan fasilitas yang kamu butuhkan.</p>
            </div>
            <div class="p-6 rounded-2xl bg-white/10 border border-white/15">
                <h3 class="text-base font-bold mb-2">Kontak Pemilik Langsung</h3>
                <p class="text-xs text-cream-100/80 leading-relaxed">Hubungi pemilik kost lewat WhatsApp, lihat lokasi lewat Google Maps, lalu ajukan booking.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="bg-cream-100 rounded-3xl border border-cream-200 overflow-hidden grid grid-cols-1 md:grid-cols-2 items-center">
        <div class="p-8 sm:p-12">
            <span class="text-[11px] font-bold uppercase tracking-widest text-earth-600">MULAI SEKARANG</span>
            <h2 class="font-serif text-3xl font-bold text-stone-900 mt-1">KostMate, Teman Terbaik Cari Kost</h2>
            <p class="text-sm text-stone-600 mt-2 mb-6">Cari, bandingkan, dan ajukan booking kost dengan lebih mudah.</p>
            <a href="{{ route('kost.cari') }}" class="inline-block px-6 py-3 rounded-xl bg-stone-900 text-white text-xs font-semibold hover:bg-stone-800 transition">
                Mulai Cari Kost &rarr;
            </a>
        </div>
        <div class="h-64 md:h-full bg-cream-200">
            <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1000&q=80" alt="KostMate" class="w-full h-full object-cover">
        </div>
    </div>
</section>
@endsection
