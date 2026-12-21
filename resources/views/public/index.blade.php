@extends('layouts.app')

@section('title', 'KostMate — Temukan Kost yang Tepat untukmu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
    <!-- Breadcrumb -->
    <div class="text-xs text-stone-400 mb-3">
        <a href="{{ route('home') }}" class="hover:text-earth-700">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-stone-700 font-medium">Cari Kost</span>
    </div>

    <!-- Header & Search Bar -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900">Temukan Kost yang Tepat untukmu</h1>
            <p class="text-sm text-stone-500 mt-1">Menampilkan {{ $kosts->count() }} kost sesuai pencarian kamu</p>
        </div>

        <form action="{{ route('kost.cari') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari lokasi atau kecamatan..."
                class="w-full md:w-72 px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-earth-600">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-sm font-semibold hover:bg-earth-700 transition shrink-0">
                Cari
            </button>
        </form>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        <!-- Left Sidebar: Filter Pencarian -->
        <aside class="bg-white rounded-2xl border border-cream-200 p-5">
            <h2 class="text-sm font-bold text-stone-800 pb-3 border-b border-cream-200 mb-4">Filter Pencarian</h2>

            <form action="{{ route('kost.cari') }}" method="GET" class="space-y-5 text-xs">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <!-- Kecamatan -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">KECAMATAN</h3>
                    <div class="space-y-2">
                        @foreach($kecamatans as $kec)
                            <label class="flex items-center gap-2 text-stone-700 cursor-pointer">
                                <input type="radio" name="kecamatan" value="{{ $kec }}" {{ request('kecamatan') === $kec ? 'checked' : '' }}
                                    class="rounded border-cream-200 text-earth-600 focus:ring-earth-600">
                                <span>{{ $kec }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Harga Sewa -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">HARGA SEWA MAKSIMAL</h3>
                    <div class="space-y-2">
                        @foreach([1000000 => '≤ Rp 1.000.000', 1500000 => '≤ Rp 1.500.000', 2000000 => '≤ Rp 2.000.000'] as $val => $label)
                            <label class="flex items-center gap-2 text-stone-700 cursor-pointer">
                                <input type="radio" name="harga_max" value="{{ $val }}" {{ request('harga_max') == $val ? 'checked' : '' }}
                                    class="rounded border-cream-200 text-earth-600 focus:ring-earth-600">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Jenis Kelamin / Tipe Kost -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">JENIS KELAMIN</h3>
                    <div class="space-y-2">
                        @foreach(['Putra', 'Putri', 'Campur'] as $tipe)
                            <label class="flex items-center gap-2 text-stone-700 cursor-pointer">
                                <input type="radio" name="tipe_kost" value="{{ $tipe }}" {{ request('tipe_kost') === $tipe ? 'checked' : '' }}
                                    class="rounded border-cream-200 text-earth-600 focus:ring-earth-600">
                                <span>{{ $tipe }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Fasilitas -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2.5">FASILITAS</h3>
                    <div class="space-y-2 max-h-40 overflow-y-auto">
                        @foreach($fasilitasList as $fas)
                            <label class="flex items-center gap-2 text-stone-700 cursor-pointer">
                                <input type="checkbox" name="fasilitas[]" value="{{ $fas->id_fasilitas }}"
                                    {{ in_array($fas->id_fasilitas, (array) request('fasilitas', [])) ? 'checked' : '' }}
                                    class="rounded border-cream-200 text-earth-600 focus:ring-earth-600">
                                <span>{{ $fas->nama_fasilitas }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-2 space-y-2">
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-earth-600 text-white font-semibold hover:bg-earth-700 transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('kost.cari') }}" class="block w-full text-center py-2.5 rounded-xl border border-cream-200 text-stone-700 font-semibold hover:bg-cream-100 transition">
                        Reset Filter
                    </a>
                </div>
            </form>
        </aside>

        <!-- Right Content: Kost Grid -->
        <div class="lg:col-span-3">
            <div class="flex items-center justify-between mb-5">
                <span class="text-xs text-stone-500">Urutkan berdasarkan</span>
                <form action="{{ route('kost.cari') }}" method="GET">
                    @foreach(request()->except('sort') as $k => $v)
                        @if(is_string($v))
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach
                    <select name="sort" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-cream-200 bg-white text-xs font-medium text-stone-700">
                        <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ request('sort') === 'termurah' ? 'selected' : '' }}>Harga terendah</option>
                        <option value="termahal" {{ request('sort') === 'termahal' ? 'selected' : '' }}>Harga tertinggi</option>
                    </select>
                </form>
            </div>

            @if($kosts->isEmpty())
                <div class="bg-white rounded-2xl border border-cream-200 p-12 text-center">
                    <p class="text-stone-600 font-medium text-sm">Tidak ada kost yang sesuai dengan filter pencarian.</p>
                    <a href="{{ route('home') }}" class="inline-block mt-3 text-xs text-earth-700 font-bold hover:underline">Reset Filter</a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($kosts as $kost)
                        @php $tersedia = $kost->kamars->sum('jumlah_tersedia'); @endphp
                        <a href="{{ route('kost.show', $kost->id_kost) }}" class="group bg-white rounded-2xl border border-cream-200 overflow-hidden hover:shadow-md transition flex flex-col">
                            <div class="relative h-52 bg-cream-100 overflow-hidden">
                                @if($kost->foto_utama)
                                    <img src="{{ $kost->foto_utama->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-stone-400 text-xs">Belum ada foto</div>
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
                                    @if($tersedia > 0)
                                        <span class="text-xs font-semibold text-stone-700">Tersisa {{ $tersedia }} kamar</span>
                                    @else
                                        <span class="text-xs font-semibold text-red-600">Kamar penuh</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
