@extends('layouts.dashboard')

@section('title', $kost->nama_kost . ' — Data Kost Admin — KostMate')
@section('breadcrumb')
    Admin / <a href="{{ route('admin.kosts') }}" class="hover:underline">Data Kost</a> / <strong class="text-stone-800">{{ $kost->nama_kost }}</strong>
@endsection

@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
@php
    $vClass = match($kost->status_verifikasi) {
        'Terverifikasi' => 'bg-emerald-50 text-emerald-700',
        'Perlu Perbaikan' => 'bg-red-50 text-red-700',
        default => 'bg-amber-50 text-amber-700',
    };
    $isTerverifikasi = $kost->status_verifikasi === 'Terverifikasi';
    $isTayang = $kost->status_tayang === 'Tayang';
    $rawPhone = preg_replace('/[^0-9]/', '', $kost->pemilik->no_hp ?? '');
    $waPhone = str_starts_with($rawPhone, '0') ? '62' . substr($rawPhone, 1) : $rawPhone;
    $fotos = $kost->fotos;
    $extraFotos = max(0, $fotos->count() - 3);
    $aturanLines = collect(preg_split('/\r\n|\r|\n/', (string) $kost->aturan))
        ->map(fn($l) => trim(ltrim($l, "-•* \t")))
        ->filter()
        ->values();
@endphp

<!-- Back Link -->
<a href="{{ route('admin.kosts') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-earth-700 mb-4 transition">
    <span>&larr;</span>
    <span>Kembali ke Data Kost</span>
</a>

<!-- Header -->
<div class="flex flex-wrap items-start justify-between gap-4 mb-6">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">{{ $kost->nama_kost }}</h1>
        <p class="text-sm text-stone-500 mt-1">
            {{ $kost->pemilik->nama ?? '-' }} &middot; Kec. {{ $kost->kecamatan }} &middot; Kost {{ $kost->tipe_kost }}
        </p>
    </div>

    <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $vClass }}">&bull; {{ $kost->status_verifikasi }}</span>
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $isTayang ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
            &bull; {{ $isTayang ? 'Tayang' : 'Tidak tayang' }}
        </span>
    </div>
</div>

<!-- Main 2-Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <!-- Left Content (2/3) -->
    <div class="lg:col-span-2 space-y-5">
        <!-- Alert Perlu Perbaikan -->
        @if($kost->status_verifikasi === 'Perlu Perbaikan' || $kost->catatan_admin)
            <div class="bg-red-50/80 border border-red-200/80 rounded-2xl p-4 flex items-start gap-3 text-xs">
                <svg class="w-4 h-4 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                </svg>
                <div>
                    <strong class="text-red-800 block">
                        Perlu perbaikan &middot; dikembalikan {{ $kost->updated_at->format('d M Y') }}
                    </strong>
                    <p class="text-red-700/90 mt-1 leading-relaxed">
                        {{ $kost->catatan_admin ?? 'Data kost perlu dilengkapi kembali sebelum dapat diverifikasi.' }}
                    </p>
                </div>
            </div>
        @endif

        <!-- Photo Gallery (1 big + 2 small) -->
        @if($fotos->isNotEmpty())
            <div class="grid grid-cols-4 gap-3">
                @foreach($fotos->take(3) as $idx => $foto)
                    <div class="{{ $idx === 0 ? 'col-span-2' : 'col-span-1' }} h-44 rounded-2xl overflow-hidden bg-cream-100 border border-cream-200 relative">
                        <img src="{{ $foto->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover">
                        @if($idx === 2 && $extraFotos > 0)
                            <div class="absolute inset-0 bg-black/45 flex items-end justify-center pb-3">
                                <span class="px-2.5 py-1 rounded-full bg-black/60 text-white text-[11px] font-semibold">+{{ $extraFotos }} foto</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Informasi Kost Card -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-5">Informasi Kost</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8 text-xs">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">TIPE KOST</div>
                    <div class="text-sm text-stone-900">{{ $kost->tipe_kost }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">KECAMATAN</div>
                    <div class="text-sm text-stone-900">{{ $kost->kecamatan }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">PEMILIK</div>
                    <div class="text-sm text-stone-900">{{ $kost->pemilik->nama ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">KONTAK</div>
                    <div class="text-sm text-stone-900">{{ $kost->pemilik->no_hp ?? '-' }}</div>
                </div>
                <div class="sm:col-span-2">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">ALAMAT</div>
                    <div class="text-sm text-stone-900">{{ $kost->alamat }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">TAUTAN GOOGLE MAPS</div>
                    @if($kost->link_google_maps)
                        <a href="{{ $kost->link_google_maps }}" target="_blank" class="text-sm text-earth-700 hover:underline break-all">
                            {{ Str::limit(preg_replace('#^https?://#', '', $kost->link_google_maps), 36) }}
                        </a>
                    @else
                        <span class="text-sm text-stone-400">Tidak tersedia</span>
                    @endif
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">TANGGAL DIAJUKAN</div>
                    <div class="text-sm text-stone-900">{{ $kost->created_at->format('d M Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Aturan Kost Card -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-4">Aturan Kost</h2>
            @if($aturanLines->isNotEmpty())
                <ul class="space-y-2.5 text-sm text-stone-700">
                    @foreach($aturanLines as $rule)
                        <li class="flex items-start gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cream-300 mt-2 shrink-0"></span>
                            <span>{{ $rule }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-stone-400">Belum ada aturan kost yang dicantumkan.</p>
            @endif
        </div>

        <!-- Fasilitas Card -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-4">Fasilitas</h2>
            @if($kost->fasilitas->isNotEmpty())
                <div class="flex flex-wrap gap-2.5">
                    @foreach($kost->fasilitas as $fas)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-cream-200 bg-white text-xs text-stone-700">
                            <span class="text-earth-600">&#10003;</span>
                            <span>{{ $fas->nama_fasilitas }}</span>
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-stone-400">Belum ada fasilitas yang dicantumkan.</p>
            @endif
        </div>

        <!-- Tipe Kamar Card -->
        <div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
            <div class="px-6 pt-6 pb-3">
                <h2 class="font-serif text-lg font-bold text-stone-900">Tipe Kamar</h2>
            </div>
            <table class="min-w-[600px] w-full text-left text-xs">
                <thead class="text-stone-400 text-[10px] uppercase tracking-wider border-b border-cream-100">
                    <tr>
                        <th class="px-6 py-3">TIPE</th>
                        <th class="px-6 py-3">HARGA / BULAN</th>
                        <th class="px-6 py-3">JUMLAH</th>
                        <th class="px-6 py-3">TERSEDIA</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse($kost->kamars as $kamar)
                        <tr>
                            <td class="px-6 py-4 font-bold text-stone-900">{{ $kamar->tipe_kamar }}</td>
                            <td class="px-6 py-4 text-stone-700">Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-stone-700">{{ $kamar->jumlah_kamar }} kamar</td>
                            <td class="px-6 py-4 text-stone-900 font-semibold">{{ $kamar->jumlah_tersedia }} kamar</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-stone-400">Belum ada tipe kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Sidebar (1/3) -->
    <div class="space-y-5">
        <!-- Status & Action Card -->
        <div class="bg-white rounded-2xl border border-cream-200 p-5 space-y-5">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-2">STATUS VERIFIKASI</div>
                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold {{ $vClass }}">&bull; {{ $kost->status_verifikasi }}</span>
                <div class="text-[11px] text-stone-500 mt-1.5">
                    @if($kost->status_verifikasi === 'Perlu Perbaikan')
                        Dikembalikan {{ $kost->updated_at->format('d M Y') }}
                    @elseif($kost->status_verifikasi === 'Terverifikasi')
                        Disetujui {{ $kost->updated_at->format('d M Y') }}
                    @else
                        Diajukan {{ $kost->created_at->format('d M Y') }}
                    @endif
                </div>
            </div>

            <div class="border-t border-cream-100 pt-4">
                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">STATUS TAYANG</div>
                <div class="flex items-center justify-between gap-2">
                    <form action="{{ route('admin.kost.toggle_tayang', $kost->id_kost) }}" method="POST" class="flex items-center gap-2.5">
                        @csrf
                        <button type="submit" {{ !$isTerverifikasi ? 'disabled' : '' }}
                            class="w-10 h-5 rounded-full transition relative {{ $isTayang ? 'bg-earth-600' : 'bg-stone-200' }} {{ !$isTerverifikasi ? 'opacity-60 cursor-not-allowed' : '' }}">
                            <span class="block w-4 h-4 rounded-full bg-white shadow transform transition {{ $isTayang ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                        </button>
                        <span class="text-xs font-bold text-stone-800">{{ $isTayang ? 'Tayang' : 'Tidak tayang' }}</span>
                    </form>
                    @if(!$isTerverifikasi)
                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    @endif
                </div>
                @if(!$isTerverifikasi)
                    <p class="text-[11px] text-stone-400 mt-1.5">Aktif setelah kost berstatus Terverifikasi.</p>
                @endif
            </div>

            <div class="border-t border-cream-100 pt-4 space-y-2.5">
                <button type="button" onclick="openPengingatModal()"
                   class="w-full py-2.5 rounded-xl bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200 transition flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                    </svg>
                    <span>Kirim Pengingat</span>
                </button>
                @if($kost->status_verifikasi === 'Menunggu Verifikasi')
                    <a href="{{ route('admin.verifikasi', ['kost' => $kost->id_kost]) }}"
                       class="w-full py-2.5 rounded-xl border border-cream-200 bg-white text-stone-800 text-xs font-semibold hover:bg-cream-50 transition block text-center">
                        Buka di Verifikasi Kost
                    </a>
                @endif
                <button type="button" onclick="openKontakModal()"
                    class="w-full py-2.5 rounded-xl border border-cream-200 bg-white text-stone-800 text-xs font-semibold hover:bg-cream-50 transition flex items-center justify-center gap-2">
                    <svg class="w-3.5 h-3.5 text-stone-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                    </svg>
                    <span>Hubungi Pemilik</span>
                </button>
            </div>
        </div>

        <!-- Riwayat Verifikasi Card -->
        <div class="bg-white rounded-2xl border border-cream-200 p-5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-4">RIWAYAT VERIFIKASI</div>
            <div class="space-y-4 text-xs relative before:content-[''] before:absolute before:left-[4px] before:top-2 before:bottom-2 before:w-px before:bg-cream-200">
                @if($kost->status_verifikasi === 'Perlu Perbaikan')
                    <div class="relative pl-5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-600 absolute left-0 top-1"></span>
                        <strong class="text-stone-900 block">Dikembalikan untuk perbaikan</strong>
                        <span class="text-stone-400 text-[11px]">{{ $kost->updated_at->format('d M Y') }}</span>
                    </div>
                @elseif($kost->status_verifikasi === 'Terverifikasi')
                    <div class="relative pl-5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 absolute left-0 top-1"></span>
                        <strong class="text-stone-900 block">Disetujui &amp; terverifikasi</strong>
                        <span class="text-stone-400 text-[11px]">{{ $kost->updated_at->format('d M Y') }}</span>
                    </div>
                @endif
                <div class="relative pl-5">
                    <span class="w-2.5 h-2.5 rounded-full bg-earth-600 absolute left-0 top-1"></span>
                    <strong class="text-stone-900 block">Diajukan oleh pemilik</strong>
                    <span class="text-stone-400 text-[11px]">{{ $kost->created_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hubungi Pemilik (admin-kost-detail-kontak-modal 1.png) -->
<div id="kontakModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-7 shadow-xl">
        <h3 class="font-serif text-2xl font-bold text-stone-900">Hubungi pemilik</h3>
        <p class="text-xs text-stone-500 mt-1 mb-5">Kontak pemilik {{ $kost->nama_kost }}.</p>

        <div class="divide-y divide-cream-100 border-t border-b border-cream-100 text-xs mb-6">
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 text-stone-500">
                    <svg class="w-4 h-4 text-earth-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                    <span>Nama</span>
                </div>
                <strong class="text-stone-900">{{ $kost->pemilik->nama ?? '-' }}</strong>
            </div>
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 text-stone-500">
                    <svg class="w-4 h-4 text-earth-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                    </svg>
                    <span>WhatsApp / HP</span>
                </div>
                <strong class="text-stone-900">0812-3456-7801</strong>
            </div>
            <div class="py-3.5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2.5 text-stone-500">
                    <svg class="w-4 h-4 text-earth-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    <span>Email</span>
                </div>
                <strong class="text-stone-900">{{ $kost->pemilik->email ?? '-' }}</strong>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="button" onclick="closeKontakModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50">Tutup</button>
            <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 text-center">Buka WhatsApp</a>
        </div>
    </div>
</div>

<!-- Modal Kirim Pengingat (admin-verifikasi-perbaikan-pengingat 1.png) -->
<div id="pengingatModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Kirim pengingat ke pemilik?</h3>
        <p class="text-xs text-stone-500 mt-2 leading-relaxed">
            {{ $kost->pemilik->nama ?? 'Pemilik Kost' }} akan menerima notifikasi untuk segera memperbaiki {{ $kost->nama_kost }}.
        </p>
        <div class="grid grid-cols-2 gap-3 mt-6">
            <button type="button" onclick="closePengingatModal()" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50 transition">
                Batal
            </button>
            <button type="button" onclick="closePengingatModal(); alert('Pengingat berhasil dikirim ke pemilik.');" class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                Kirim Pengingat
            </button>
        </div>
    </div>
</div>

<script>
    function openKontakModal() {
        const m = document.getElementById('kontakModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeKontakModal() {
        const m = document.getElementById('kontakModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openPengingatModal() {
        const m = document.getElementById('pengingatModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closePengingatModal() {
        const m = document.getElementById('pengingatModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
