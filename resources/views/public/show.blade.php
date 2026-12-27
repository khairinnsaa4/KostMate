@extends('layouts.app')

@section('title', $kost->nama_kost . ' — KostMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <!-- Breadcrumb -->
    <div class="text-xs text-stone-400 mb-4">
        <a href="{{ route('home') }}" class="hover:text-earth-700">Beranda</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('kost.cari') }}" class="hover:text-earth-700">Cari Kost</a>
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
            @if($kost->kamars->count() > 1)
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
                                        @if($kamar->ukuran_kamar)
                                            {{ $kamar->ukuran_kamar }} &middot;
                                        @endif
                                        {{ $kamar->deskripsi_singkat ?: '' }}
                                    </p>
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
                                <div class="mt-3 pt-3 border-t border-cream-100 flex justify-end">
                                    @auth
                                        @if(auth()->user()->isMahasiswa())
                                            <a href="{{ route('mahasiswa.booking.create', $kamar->id_kamar) }}" class="inline-block py-2 px-5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                                Pilih Kamar
                                            </a>
                                        @else
                                            <p class="text-xs text-stone-400">Masuk sebagai Mahasiswa untuk booking.</p>
                                        @endif
                                    @else
                                        <button type="button" onclick="openGuestLoginModal({{ $kamar->id_kamar }})" class="inline-block py-2 px-5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                            Pilih Kamar
                                        </button>
                                    @endauth
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Lokasi -->
            <div class="pt-4 border-t border-cream-200">
                <h2 class="font-serif text-lg font-bold text-stone-900 mb-3">Lokasi</h2>
                <div class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
                    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <strong class="text-sm text-stone-800 block">{{ $kost->alamat }}</strong>
                            <span class="text-xs text-stone-500">Kec. {{ $kost->kecamatan }}, Kota Lhokseumawe</span>
                        </div>
                        @if($kost->link_google_maps)
                            <a href="{{ $kost->link_google_maps }}" target="_blank" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100 transition">
                                Buka Google Maps
                            </a>
                        @endif
                    </div>
                    <div class="w-full h-64 border-t border-cream-200 bg-cream-100">
                        <iframe
                            title="Peta lokasi {{ $kost->nama_kost }}"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q={{ urlencode($kost->nama_kost . ' ' . $kost->alamat . ' Lhokseumawe') }}&output=embed">
                        </iframe>
                    </div>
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

            @php
                $firstAvailableKamar = $kost->kamars->first(fn ($k) => $k->cekKetersediaan());
            @endphp

            @if($kost->kamars->count() > 1)
                <div class="p-3.5 rounded-xl bg-cream-100 text-xs text-stone-600">
                    Pilih tipe kamar di sebelah kiri atau langsung klik Booking Kamar.
                </div>
            @endif

            @if($firstAvailableKamar)
                @auth
                    @if(auth()->user()->isMahasiswa())
                        <a href="{{ route('mahasiswa.booking.create', $firstAvailableKamar->id_kamar) }}" class="block w-full text-center py-3 rounded-xl bg-earth-600 text-white text-sm font-semibold hover:bg-earth-700 transition">
                            Booking Kamar
                        </a>
                    @else
                        <p class="text-xs text-stone-400 text-center">Masuk sebagai Mahasiswa untuk booking.</p>
                    @endif
                @else
                    <button type="button" onclick="openGuestLoginModal({{ $firstAvailableKamar->id_kamar }})" class="block w-full text-center py-3 rounded-xl bg-earth-600 text-white text-sm font-semibold hover:bg-earth-700 transition">
                        Booking Kamar
                    </button>
                @endauth
            @else
                <span class="block w-full text-center py-3 rounded-xl bg-stone-200 text-stone-500 text-sm font-semibold cursor-not-allowed">
                    Kamar Penuh
                </span>
            @endif

            @php
                $waNumber = preg_replace('/[^0-9]/', '', $kost->no_whatsapp);
                if (str_starts_with($waNumber, '0')) {
                    $waNumber = '62' . substr($waNumber, 1);
                }
                $displayPhone = $kost->no_whatsapp ?: ($kost->pemilik->no_hp ?? '-');
            @endphp
            @auth
                <button type="button" onclick="openHubungiModal()"
                   class="block w-full text-center py-2.5 rounded-xl border border-cream-200 text-stone-700 text-sm font-semibold hover:bg-cream-100 transition">
                    Hubungi Pemilik
                </button>
            @else
                <button type="button" onclick="openGuestLoginModal()"
                   class="block w-full text-center py-2.5 rounded-xl border border-cream-200 text-stone-700 text-sm font-semibold hover:bg-cream-100 transition">
                    Hubungi Pemilik
                </button>
            @endauth

            @auth
                @if(auth()->user()->isMahasiswa())
                    <button type="button" id="favoritBtn" onclick="toggleFavorit({{ $kost->id_kost }})"
                       class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border {{ $isFavorited ? 'border-earth-600 bg-cream-50 text-earth-700' : 'border-cream-200 text-stone-700' }} text-sm font-semibold hover:bg-cream-100 transition">
                        <svg id="favoritIcon" class="w-4 h-4 {{ $isFavorited ? 'fill-red-500 text-red-500' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span id="favoritBtnLabel">{{ $isFavorited ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' }}</span>
                    </button>
                @endif
            @else
                <button type="button" onclick="openGuestLoginModal()"
                   class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl border border-cream-200 text-stone-700 text-sm font-semibold hover:bg-cream-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Simpan ke Favorit
                </button>
            @endauth

            <p class="text-[11px] text-center text-stone-400">Pembayaran dilakukan langsung dengan pemilik kost.</p>
        </aside>
    </div>
</div>

<!-- Modal Hubungi Pemilik -->
<div id="hubungiModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Hubungi pemilik</h3>
        <p class="text-xs text-stone-500 mt-1">{{ $kost->nama_kost }} &middot; {{ $kost->pemilik->nama ?? 'Pemilik Kost' }}</p>

        <div class="mt-5 divide-y divide-cream-100 text-xs text-left border-t border-b border-cream-100">
            <div class="py-3 flex items-center justify-between">
                <span class="text-stone-500">Nama pemilik</span>
                <strong class="text-stone-900">{{ $kost->pemilik->nama ?? 'Pemilik Kost' }}</strong>
            </div>
            <div class="py-3 flex items-center justify-between">
                <span class="text-stone-500">WhatsApp / HP</span>
                <strong class="text-stone-900">{{ $displayPhone }}</strong>
            </div>
            <div class="py-3 flex items-center justify-between">
                <span class="text-stone-500">Jam respon</span>
                <strong class="text-stone-900">08.00 – 21.00</strong>
            </div>
        </div>

        <p class="text-[11px] text-stone-400 mt-4">Sebutkan bahwa kamu menemukan kost ini lewat KostMate.</p>

        <div class="grid grid-cols-2 gap-3 mt-5">
            <button type="button" onclick="closeHubungiModal()" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50 transition">
                Tutup
            </button>
            <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo, saya tertarik dengan ' . $kost->nama_kost . ' di KostMate.') }}"
               target="_blank"
               class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition text-center">
                Chat via WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Modal Simpan ke Favorit -->
<div id="favoritModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Disimpan ke favorit</h3>
        <p class="text-xs text-stone-500 mt-2">{{ $kost->nama_kost }} ada di daftar Kost Favorit kamu.</p>
        <div class="grid grid-cols-2 gap-3 mt-6">
            <button type="button" onclick="closeFavoritModal()" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50 transition">
                Tutup
            </button>
            <a href="{{ route('mahasiswa.favorit') }}" class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition text-center">
                Lihat Favorit
            </a>
        </div>
    </div>
</div>

<!-- Modal Masuk untuk Melanjutkan (Guest) -->
<div id="guestLoginModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl relative">
        <button type="button" onclick="closeGuestLoginModal()" aria-label="Tutup"
            class="absolute top-4 right-4 w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100 flex items-center justify-center">&times;</button>
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Masuk untuk melanjutkan</h3>
        <p class="text-xs text-stone-500 mt-2 leading-relaxed">
            Kamu perlu masuk atau membuat akun mahasiswa untuk mengajukan booking dan menghubungi pemilik kost.
        </p>
        <p class="text-[11px] text-stone-400 mt-2">
            Mencari dan melihat detail kost tetap bisa tanpa akun.
        </p>
        <div class="grid grid-cols-2 gap-3 mt-6">
            <a id="guestRegisterLink" href="{{ route('register') }}" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50 transition text-center">
                Daftar Akun
            </a>
            <a id="guestLoginLink" href="{{ route('login') }}" class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition text-center">
                Masuk
            </a>
        </div>
    </div>
</div>

<script>
    function openGuestLoginModal(kamarId = null) {
        const regLink = document.getElementById('guestRegisterLink');
        const logLink = document.getElementById('guestLoginLink');
        const baseReg = "{{ route('register') }}";
        const baseLog = "{{ route('login') }}";
        if (kamarId) {
            regLink.href = baseReg + '?booking_kamar=' + encodeURIComponent(kamarId);
            logLink.href = baseLog + '?booking_kamar=' + encodeURIComponent(kamarId);
        } else {
            regLink.href = baseReg;
            logLink.href = baseLog;
        }
        const m = document.getElementById('guestLoginModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeGuestLoginModal() {
        const m = document.getElementById('guestLoginModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openHubungiModal() {
        const m = document.getElementById('hubungiModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeHubungiModal() {
        const m = document.getElementById('hubungiModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openFavoritModal() {
        const m = document.getElementById('favoritModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeFavoritModal() {
        const m = document.getElementById('favoritModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    async function toggleFavorit(kostId) {
        try {
            const res = await fetch("{{ url('/mahasiswa/favorit') }}/" + kostId, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });
            if (!res.ok) return;
            const data = await res.json();
            const btn = document.getElementById('favoritBtn');
            const icon = document.getElementById('favoritIcon');
            const label = document.getElementById('favoritBtnLabel');
            if (data.saved) {
                btn.classList.add('border-earth-600', 'bg-cream-50', 'text-earth-700');
                btn.classList.remove('border-cream-200', 'text-stone-700');
                icon.classList.add('fill-red-500', 'text-red-500');
                label.textContent = 'Tersimpan di Favorit';
                openFavoritModal();
            } else {
                btn.classList.remove('border-earth-600', 'bg-cream-50', 'text-earth-700');
                btn.classList.add('border-cream-200', 'text-stone-700');
                icon.classList.remove('fill-red-500', 'text-red-500');
                label.textContent = 'Simpan ke Favorit';
            }
        } catch (e) {
            console.error(e);
        }
    }
</script>
@endsection
