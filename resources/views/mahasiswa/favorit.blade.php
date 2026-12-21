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
    <p class="text-sm text-stone-500 mt-1">Daftar kost pilihan yang kamu simpan.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($favorits as $kost)
        <a href="{{ route('kost.show', $kost->id_kost) }}" class="group bg-white rounded-2xl border border-cream-200 overflow-hidden hover:shadow-md transition flex flex-col">
            <div class="relative h-48 bg-cream-100 overflow-hidden">
                @if($kost->foto_utama)
                    <img src="{{ $kost->foto_utama->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                @endif
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-stone-800 shadow-sm">{{ $kost->tipe_kost }}</span>
            </div>
            <div class="p-5">
                <h3 class="text-base font-bold text-stone-900">{{ $kost->nama_kost }}</h3>
                <p class="text-xs text-stone-500 mt-1">Kec. {{ $kost->kecamatan }}</p>
                <div class="mt-3 pt-3 border-t border-cream-100 flex items-center justify-between">
                    <span class="text-sm font-bold text-stone-900">Rp {{ number_format($kost->harga_terendah ?? 0, 0, ',', '.') }}<span class="text-xs font-normal text-stone-400">/bulan</span></span>
                    <span class="text-xs font-semibold text-earth-700">Lihat Detail &rarr;</span>
                </div>
            </div>
        </a>
    @empty
        <div class="md:col-span-2 bg-white rounded-2xl border border-cream-200 p-10 text-center text-stone-400 text-sm">
            Belum ada kost favorit.
        </div>
    @endforelse
</div>
@endsection
