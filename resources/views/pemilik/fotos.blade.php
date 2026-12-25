@extends('layouts.dashboard')

@section('title', 'Foto Kost — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Foto Kost</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Foto Kost</h1>
    <p class="text-sm text-stone-500 mt-1">Kelola galeri foto untuk setiap kost milikmu.</p>
</div>

<div class="space-y-6">
    @forelse($kosts as $kost)
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-serif text-lg font-bold text-stone-900">{{ $kost->nama_kost }}</h2>
                    <span class="text-xs text-stone-400">{{ $kost->fotos->count() }} foto terunggah</span>
                </div>
                <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}" class="text-xs font-semibold text-earth-700 hover:underline">Kelola di Form Kost &rarr;</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                @foreach($kost->fotos as $foto)
                    <div class="relative rounded-xl overflow-hidden border border-cream-200">
                        <img src="{{ $foto->url }}" class="w-full h-28 object-cover">
                        <form action="{{ route('pemilik.foto.destroy', $foto->id_foto) }}" method="POST" class="absolute top-1.5 right-1.5">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2 py-0.5 rounded bg-red-600 text-white text-[10px] font-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('pemilik.foto.store', $kost->id_kost) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3 pt-3 border-t border-cream-100">
                @csrf
                <input type="file" name="foto" accept="image/*" required class="max-w-full rounded-xl border border-cream-200 bg-white px-2 py-1.5 text-xs text-stone-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-earth-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-earth-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-earth-700">
                <select name="jenis_foto" class="px-3 py-1.5 rounded-lg border border-cream-200 text-xs bg-white">
                    <option value="utama">Foto Utama</option>
                    <option value="kost">Area Kost</option>
                    <option value="kamar">Kamar</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold">+ Unggah Foto</button>
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-cream-200 p-8 text-center text-stone-400 text-xs">Belum ada kost.</div>
    @endforelse
</div>
@endsection
