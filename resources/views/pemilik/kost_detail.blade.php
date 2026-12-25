@extends('layouts.dashboard')

@section('title', $kost->nama_kost . ' — KostMate')
@section('breadcrumb')
    Pemilik Kost / Data Kost / <strong class="text-stone-800">{{ $kost->nama_kost }}</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="mb-4">
    <a href="{{ route('pemilik.kosts') }}" class="text-xs text-stone-500 hover:text-earth-700">&larr; Kembali ke Data Kost</a>
</div>

<div class="flex flex-wrap items-start justify-between gap-4 mb-5">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">{{ $kost->nama_kost }}</h1>
        <p class="text-xs text-stone-500 mt-1">Kec. {{ $kost->kecamatan }} &middot; Kost {{ $kost->tipe_kost }}</p>
    </div>

    <div class="flex items-center gap-2.5">
        @if($kost->status_verifikasi === 'Terverifikasi')
            <span class="px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">&bull; Terverifikasi</span>
        @elseif($kost->status_verifikasi === 'Perlu Perbaikan')
            <span class="px-3 py-1.5 rounded-full bg-red-50 text-red-700 text-xs font-semibold">&bull; Perlu Perbaikan</span>
        @else
            <span class="px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">&bull; Menunggu Verifikasi</span>
        @endif

        @if($kost->status_verifikasi === 'Menunggu Verifikasi')
            <button type="button" disabled title="Data kost dikunci selama proses verifikasi"
                class="px-4 py-2 rounded-xl bg-cream-100 text-stone-400 text-xs font-semibold cursor-not-allowed inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                Edit Data
            </button>
        @else
            <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}"
                class="px-4 py-2 rounded-xl border border-cream-200 bg-white text-stone-700 text-xs font-semibold hover:bg-cream-50 transition inline-flex items-center gap-1.5">
                Edit Data
            </a>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <!-- Left Column -->
    <div class="lg:col-span-2 space-y-5">
        @if($kost->status_verifikasi === 'Menunggu Verifikasi')
            <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/70 flex items-start gap-3">
                <svg class="w-4 h-4 text-amber-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-xs">
                    <strong class="text-stone-900 block">Sedang diperiksa admin</strong>
                    <span class="text-stone-600">Data kost dikunci selama proses verifikasi. Kamu akan mendapat notifikasi setelah selesai.</span>
                </div>
            </div>
        @endif

        <!-- Photo Gallery -->
        @if($kost->fotos->count() > 0)
            <div class="grid grid-cols-4 gap-3">
                <div class="col-span-2 rounded-2xl overflow-hidden bg-cream-100 h-44">
                    <img src="{{ $kost->fotos->first()->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover">
                </div>
                @foreach($kost->fotos->slice(1, 2) as $idx => $foto)
                    <div class="relative rounded-2xl overflow-hidden bg-cream-100 h-44">
                        <img src="{{ $foto->url }}" alt="{{ $kost->nama_kost }}" class="w-full h-full object-cover">
                        @if($loop->last && $kost->fotos->count() > 3)
                            <div class="absolute inset-0 bg-black/45 flex items-center justify-center">
                                <span class="px-2.5 py-1 rounded-full bg-black/60 text-white text-xs font-semibold">+{{ $kost->fotos->count() - 3 }} foto</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Informasi Kost -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-base font-bold text-stone-900 mb-4">Informasi Kost</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-8 text-xs">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">TIPE KOST</div>
                    <div class="text-sm text-stone-900">Kost {{ $kost->tipe_kost }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">KECAMATAN</div>
                    <div class="text-sm text-stone-900">{{ $kost->kecamatan }}</div>
                </div>
                <div class="sm:col-span-2">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">ALAMAT</div>
                    <div class="text-sm text-stone-900">{{ $kost->alamat }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">NOMOR WHATSAPP</div>
                    <div class="text-sm text-stone-900">0812-3456-7801</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">TANGGAL DIAJUKAN</div>
                    <div class="text-sm text-stone-900">{{ $kost->created_at ? $kost->created_at->format('d M Y') : '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Aturan Kost -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-base font-bold text-stone-900 mb-3">Aturan Kost</h2>
            @php
                $aturanList = collect(preg_split('/[\r\n,]+/', (string) $kost->peraturan))->map(fn($s) => trim($s))->filter();
            @endphp
            @if($aturanList->count() > 0)
                <ul class="space-y-2 text-xs text-stone-700 list-disc list-inside">
                    @foreach($aturanList as $aturan)
                        <li>{{ $aturan }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-stone-400">Belum ada aturan kost yang ditambahkan.</p>
            @endif
        </div>

        <!-- Tipe Kamar -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-base font-bold text-stone-900 mb-4">Tipe Kamar</h2>
            @if($kost->kamars->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-[560px] w-full text-left text-xs">
                        <thead>
                            <tr class="text-[10px] font-bold uppercase tracking-wider text-stone-400 border-b border-cream-100">
                                <th class="pb-3">TIPE</th>
                                <th class="pb-3">HARGA / BULAN</th>
                                <th class="pb-3">JUMLAH</th>
                                <th class="pb-3">TERSEDIA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-100">
                            @foreach($kost->kamars as $kamar)
                                <tr>
                                    <td class="py-3">
                                        <strong class="text-stone-900 block">{{ $kamar->tipe_kamar }}</strong>
                                        <span class="text-[11px] text-stone-400">{{ $kamar->ukuran_kamar ?? '-' }}</span>
                                    </td>
                                    <td class="py-3 text-stone-800">Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }}</td>
                                    <td class="py-3 text-stone-800">{{ $kamar->jumlah_total }} kamar</td>
                                    <td class="py-3 font-semibold text-stone-900">{{ $kamar->jumlah_tersedia }} kamar</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-xs text-stone-400">Belum ada tipe kamar yang ditambahkan.</p>
            @endif
        </div>
    </div>

    <!-- Right Column -->
    <div class="space-y-5">
        <!-- Status Verifikasi & Tayang -->
        <div class="bg-white rounded-2xl border border-cream-200 p-5 space-y-4">
            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-2">STATUS VERIFIKASI</div>
                @if($kost->status_verifikasi === 'Terverifikasi')
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">&bull; Terverifikasi</span>
                @elseif($kost->status_verifikasi === 'Perlu Perbaikan')
                    <span class="inline-block px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">&bull; Perlu Perbaikan</span>
                @else
                    <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">&bull; Menunggu Verifikasi</span>
                @endif
                <div class="text-[11px] text-stone-400 mt-1.5">Diajukan {{ $kost->created_at ? $kost->created_at->format('d M Y') : '-' }}</div>
            </div>

            <div class="pt-4 border-t border-cream-100">
                <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-2">STATUS TAYANG</div>
                <div class="flex items-center gap-2 text-xs font-semibold text-stone-800">
                    <span class="w-8 h-4 rounded-full {{ $kost->status_tayang ? 'bg-earth-600' : 'bg-stone-200' }} inline-block relative">
                        <span class="w-3 h-3 rounded-full bg-white absolute top-0.5 {{ $kost->status_tayang ? 'right-0.5' : 'left-0.5' }}"></span>
                    </span>
                    <span>{{ $kost->status_tayang ? 'Sedang tayang' : 'Tidak tayang' }}</span>
                </div>
                <p class="text-[11px] text-stone-400 mt-1.5">Aktif setelah kost berstatus Terverifikasi.</p>
            </div>
        </div>

        <!-- Kelola Kost Ini -->
        <div class="bg-white rounded-2xl border border-cream-200 p-5 space-y-2.5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-3">KELOLA KOST INI</div>
            <a href="{{ route('pemilik.fotos') }}" class="w-full py-2.5 px-4 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50 transition flex items-center justify-center gap-2">
                <span>Foto Kost ({{ $kost->fotos->count() }})</span>
            </a>
            <a href="{{ route('pemilik.kamar') }}" class="w-full py-2.5 px-4 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50 transition flex items-center justify-center gap-2">
                <span>Kamar &amp; Fasilitas</span>
            </a>
            <a href="{{ route('pemilik.bookings') }}" class="w-full py-2.5 px-4 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50 transition flex items-center justify-center gap-2">
                <span>Booking Masuk</span>
            </a>
        </div>

        <!-- Riwayat Verifikasi -->
        <div class="bg-white rounded-2xl border border-cream-200 p-5">
            <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-4">RIWAYAT VERIFIKASI</div>
            <div class="relative pl-5 text-xs">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 absolute left-0 top-1"></span>
                <strong class="text-stone-900 block">Diajukan untuk verifikasi</strong>
                <span class="text-[11px] text-stone-400">{{ $kost->created_at ? $kost->created_at->format('d M Y') : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
