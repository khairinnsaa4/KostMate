@extends('layouts.dashboard')

@section('title', 'Kamar & Fasilitas — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Kamar &amp; Fasilitas</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Kamar &amp; Fasilitas</h1>
    <p class="text-sm text-stone-500 mt-1">Atur tipe kamar, harga sewa, dan ketersediaan kamar.</p>
</div>

<div class="space-y-6">
    @forelse($kosts as $kost)
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-lg font-bold text-stone-900">{{ $kost->nama_kost }}</h2>
                <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}" class="text-xs font-semibold text-earth-700 hover:underline">Tambah / Edit Kamar &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($kost->kamars as $kamar)
                    <div class="border border-cream-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <strong class="text-stone-800">{{ $kamar->tipe_kamar }}</strong>
                            <span class="text-xs text-stone-500 block">Tersedia {{ $kamar->jumlah_tersedia }} dari {{ $kamar->jumlah_kamar }} kamar</span>
                        </div>
                        <form action="{{ route('pemilik.kamar.update', $kamar->id_kamar) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf @method('PUT')
                            <input type="number" name="harga_sewa" value="{{ (int) $kamar->harga_sewa }}" class="w-32 px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                            <input type="number" name="jumlah_tersedia" value="{{ $kamar->jumlah_tersedia }}" min="0" max="{{ $kamar->jumlah_kamar }}" class="w-20 px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-earth-600 text-white text-xs font-semibold">Simpan</button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-stone-400">Belum ada tipe kamar.</p>
                @endforelse
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-cream-200 p-8 text-center text-stone-400 text-xs">Belum ada kost.</div>
    @endforelse
</div>
@endsection
