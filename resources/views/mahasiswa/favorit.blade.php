@extends('layouts.dashboard')

@section('title', 'Kost Favorit — KostMate')
@section('breadcrumb')
    Mahasiswa / <strong class="text-stone-800">Kost Favorit</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Kost Favorit</h1>
    <p class="text-sm text-stone-500 mt-1">Kost yang kamu simpan untuk dibandingkan nanti.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($favorits as $kost)
        @php
            $tersisa = $kost->kamars->sum('jumlah_tersedia');
        @endphp
        <div class="group bg-white rounded-2xl border border-cream-200 overflow-hidden hover:shadow-md transition flex flex-col relative">
            <a href="{{ route('kost.show', $kost->id_kost) }}" class="relative h-48 bg-cream-100 overflow-hidden block">
                @if($kost->foto_utama)
                    <img src="{{ $kost->foto_utama->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                @endif
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-stone-800 shadow-sm">{{ $kost->tipe_kost }}</span>
            </a>

            <button type="button"
                onclick="openHapusFavoritModal('{{ route('mahasiswa.favorit.destroy', $kost->id_kost) }}', '{{ addslashes($kost->nama_kost) }}')"
                title="Hapus dari favorit"
                class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/95 shadow-sm flex items-center justify-center text-red-500 hover:bg-red-50 transition z-10">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
            </button>

            <a href="{{ route('kost.show', $kost->id_kost) }}" class="p-5 flex-1 flex flex-col">
                <h3 class="text-base font-bold text-stone-900">{{ $kost->nama_kost }}</h3>
                <p class="text-xs text-stone-500 mt-1 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    Kec. {{ $kost->kecamatan }}
                </p>

                @if($kost->fasilitas->isNotEmpty())
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        @foreach($kost->fasilitas->take(3) as $fas)
                            <span class="px-2 py-0.5 rounded-full bg-cream-100 text-stone-600 text-[11px]">&#10003; {{ $fas->nama_fasilitas }}</span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-auto pt-4 flex items-center justify-between">
                    <span class="text-sm font-bold text-stone-900">Rp {{ number_format($kost->harga_terendah ?? 0, 0, ',', '.') }}<span class="text-xs font-normal text-stone-400"> /bulan</span></span>
                    <span class="text-[11px] font-semibold text-stone-600">Tersisa {{ $tersisa }} kamar</span>
                </div>
            </a>
        </div>
    @empty
        <div class="md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-cream-200 p-12 text-center">
            <h3 class="text-base font-bold text-stone-900">Belum ada kost favorit</h3>
            <p class="text-xs text-stone-500 mt-1 mb-5">Tekan ikon hati di kost yang kamu suka untuk menyimpannya di sini.</p>
            <a href="{{ route('kost.cari') }}" class="inline-block px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">Cari Kost</a>
        </div>
    @endforelse
</div>

<!-- Modal Hapus Favorit -->
<div id="hapusFavoritModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
        </div>
        <h3 class="font-serif text-lg font-bold text-stone-900">Hapus dari favorit?</h3>
        <p id="hapusFavoritDesc" class="text-xs text-stone-500 mt-2 mb-6">Kost ini akan dihapus dari daftar Kost Favorit kamu.</p>
        <form id="hapusFavoritForm" method="POST" class="flex gap-3">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeHapusFavoritModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Ya, Hapus</button>
        </form>
    </div>
</div>

<script>
    function openHapusFavoritModal(url, namaKost) {
        document.getElementById('hapusFavoritForm').action = url;
        document.getElementById('hapusFavoritDesc').textContent = namaKost + ' akan dihapus dari daftar Kost Favorit kamu.';
        const m = document.getElementById('hapusFavoritModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeHapusFavoritModal() {
        const m = document.getElementById('hapusFavoritModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
