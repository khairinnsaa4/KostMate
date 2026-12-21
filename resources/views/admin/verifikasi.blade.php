@extends('layouts.dashboard')

@section('title', 'Verifikasi Kost — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Verifikasi Kost</strong>
@endsection

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Dashboard</a>
    <a href="{{ route('admin.pengguna') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Kelola Pengguna</a>
    <a href="{{ route('admin.verifikasi') }}" class="block px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold">Verifikasi Kost</a>
    <a href="{{ route('admin.kosts') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Data Kost</a>
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Verifikasi Kost</h1>
    <p class="text-sm text-stone-500 mt-1">Periksa kelengkapan data sebelum kost ditayangkan.</p>
</div>

@if($antrean->isEmpty())
    <div class="bg-white rounded-2xl border border-cream-200 p-10 text-center text-stone-400 text-sm">
        Tidak ada kost yang menunggu verifikasi saat ini.
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Left Queue List -->
        <div class="space-y-3">
            @foreach($antrean as $item)
                @php $isActive = $selected && $selected->id_kost === $item->id_kost; @endphp
                <a href="{{ route('admin.verifikasi', ['kost' => $item->id_kost]) }}"
                   class="block p-4 rounded-2xl border transition {{ $isActive ? 'bg-cream-100 border-earth-600' : 'bg-white border-cream-200 hover:bg-cream-50' }}">
                    <strong class="text-sm text-stone-900 block">{{ $item->nama_kost }}</strong>
                    <span class="text-xs text-stone-500">{{ $item->pemilik->nama ?? '-' }} &middot; Kec. {{ $item->kecamatan }}</span>
                </a>
            @endforeach
        </div>

        <!-- Right Detail Checklist -->
        @if($selected)
            <div class="lg:col-span-2 bg-white rounded-2xl border border-cream-200 p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                    <div>
                        <h2 class="font-serif text-2xl font-bold text-stone-900">{{ $selected->nama_kost }}</h2>
                        <p class="text-xs text-stone-500 mt-0.5">
                            Diajukan oleh {{ $selected->pemilik->nama ?? '-' }} &middot; {{ $selected->created_at->format('d M Y') }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                        &bull; {{ $selected->status_verifikasi }}
                    </span>
                </div>

                <!-- 3-Photo Strip -->
                @if($selected->fotos->isNotEmpty())
                    <div class="grid grid-cols-3 gap-3 mb-6">
                        @foreach($selected->fotos->take(3) as $foto)
                            <div class="h-28 rounded-xl overflow-hidden bg-cream-100 border border-cream-200">
                                <img src="{{ $foto->url }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-3">DAFTAR PEMERIKSAAN</div>
                <div class="divide-y divide-cream-100 text-xs mb-6">
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Identitas kost</span>
                        <span class="text-stone-500">{{ $selected->nama_kost }} &middot; {{ $selected->tipe_kost }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Alamat</span>
                        <span class="text-stone-500">{{ $selected->alamat }}, {{ $selected->kecamatan }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Aturan kost</span>
                        <span class="text-stone-500">{{ $selected->aturan ? 'Tersedia' : 'Belum diisi' }}</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Foto</span>
                        <span class="text-stone-500">{{ $selected->fotos->count() }} foto</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Kamar</span>
                        <span class="text-stone-500">{{ $selected->kamars->count() }} tipe kamar</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Fasilitas</span>
                        <span class="text-stone-500">{{ $selected->fasilitas->count() }} fasilitas</span>
                    </div>
                    <div class="py-2.5 flex justify-between">
                        <span class="font-medium text-stone-700">Tautan Google Maps</span>
                        @if($selected->link_google_maps)
                            <a href="{{ $selected->link_google_maps }}" target="_blank" class="text-earth-700 font-semibold hover:underline">Valid (Buka)</a>
                        @else
                            <span class="text-red-500">Tidak tersedia</span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-4 border-t border-cream-200">
                    <form action="{{ route('admin.kost.kembalikan', $selected->id_kost) }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="catatan_admin" placeholder="Catatan perbaikan..." required
                            class="px-3 py-2 rounded-xl border border-cream-200 text-xs w-48">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100">
                            Kembalikan untuk Perbaikan
                        </button>
                    </form>

                    <form action="{{ route('admin.kost.setuju', $selected->id_kost) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">
                            &#10003; Setujui
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endif
@endsection
