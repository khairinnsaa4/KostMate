@extends('layouts.dashboard')

@section('title', 'Verifikasi Kost — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Verifikasi Kost</strong>
@endsection

@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Verifikasi Kost</h1>
    <p class="text-sm text-stone-500 mt-1">Periksa kelengkapan data sebelum kost ditayangkan.</p>
</div>

@php
    $verifTabs = [
        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
        'Terverifikasi' => 'Terverifikasi',
        'Perlu Perbaikan' => 'Perlu Perbaikan',
    ];
@endphp

<!-- Status Tabs -->
<div class="flex flex-wrap items-center gap-6 border-b border-cream-200 mb-6 text-xs">
    @foreach($verifTabs as $statusKey => $label)
        @php $isTabActive = ($activeStatus ?? 'Menunggu Verifikasi') === $statusKey; @endphp
        <a href="{{ route('admin.verifikasi', ['status' => $statusKey]) }}"
           class="pb-3 flex items-center gap-2 border-b-2 transition font-semibold {{ $isTabActive ? 'border-earth-600 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-800' }}">
            <span>{{ $label }}</span>
            <span class="px-2 py-0.5 rounded-full text-[11px] bg-cream-100 text-stone-600">{{ $counts[$statusKey] ?? 0 }}</span>
        </a>
    @endforeach
</div>

@if($antrean->isEmpty())
    <div class="bg-white rounded-2xl border border-cream-200 p-12 text-center text-stone-400 text-sm">
        Tidak ada kost dengan status {{ strtolower($activeStatus ?? 'menunggu verifikasi') }} saat ini.
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Left Queue List -->
        <div class="space-y-3">
            @foreach($antrean as $item)
                @php $isActive = $selected && $selected->id_kost === $item->id_kost; @endphp
                <a href="{{ route('admin.verifikasi', ['status' => $activeStatus, 'kost' => $item->id_kost]) }}"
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
                    @php
                        $vBadge = match($selected->status_verifikasi) {
                            'Terverifikasi' => 'bg-emerald-50 text-emerald-700',
                            'Perlu Perbaikan' => 'bg-red-50 text-red-700',
                            default => 'bg-amber-50 text-amber-700',
                        };
                    @endphp
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $vBadge }}">
                        &bull; {{ $selected->status_verifikasi }}
                    </span>
                </div>

                @if($selected->status_verifikasi === 'Perlu Perbaikan' && $selected->catatan_admin)
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800">
                        <strong class="block mb-1">Alasan dari admin:</strong>
                        <span>{{ $selected->catatan_admin }}</span>
                    </div>
                @endif

                <!-- 3-Photo Strip -->
                @if($selected->fotos->isNotEmpty())
                    <div class="grid grid-cols-3 gap-3 mb-6">
                        @foreach($selected->fotos->take(3) as $foto)
                            <div class="h-28 rounded-xl overflow-hidden bg-cream-100 border border-cream-200">
                                <img src="{{ $foto->url }}" class="w-full h-full object-cover" alt="{{ $selected->nama_kost }}">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-3">DAFTAR PEMERIKSAAN</div>
                @php
                    $checks = [
                        ['label' => 'Identitas kost', 'val' => $selected->nama_kost . ' · ' . $selected->tipe_kost, 'ok' => true],
                        ['label' => 'Alamat', 'val' => $selected->alamat . ', ' . $selected->kecamatan, 'ok' => (bool)$selected->alamat],
                        ['label' => 'Aturan kost', 'val' => $selected->aturan ? 'Tersedia' : 'Belum diisi', 'ok' => (bool)$selected->aturan],
                        ['label' => 'Foto', 'val' => $selected->fotos->count() . ' foto', 'ok' => $selected->fotos->count() > 0],
                        ['label' => 'Kamar', 'val' => $selected->kamars->count() . ' tipe kamar', 'ok' => $selected->kamars->count() > 0],
                        ['label' => 'Fasilitas', 'val' => $selected->fasilitas->count() . ' fasilitas', 'ok' => $selected->fasilitas->count() > 0],
                    ];
                @endphp
                <div class="divide-y divide-cream-100 text-xs mb-6">
                    @foreach($checks as $c)
                        <div class="py-2.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-4 h-4 rounded {{ $c['ok'] ? 'bg-earth-600 text-white' : 'bg-stone-200 text-stone-400' }} flex items-center justify-center text-[10px] shrink-0">&#10003;</span>
                                <span class="font-medium text-stone-700">{{ $c['label'] }}</span>
                            </div>
                            <span class="text-stone-500 text-right">{{ $c['val'] }}</span>
                        </div>
                    @endforeach
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded {{ $selected->link_google_maps ? 'bg-earth-600 text-white' : 'bg-stone-200 text-stone-400' }} flex items-center justify-center text-[10px] shrink-0">&#10003;</span>
                            <span class="font-medium text-stone-700">Tautan Google Maps</span>
                        </div>
                        @if($selected->link_google_maps)
                            <a href="{{ $selected->link_google_maps }}" target="_blank" class="text-earth-700 font-semibold hover:underline">Valid</a>
                        @else
                            <span class="text-red-500">Tidak tersedia</span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-4 border-t border-cream-200">
                    @if($selected->status_verifikasi === 'Menunggu Verifikasi')
                        <button type="button" onclick="openKembalikanModal('Kembalikan untuk Perbaikan', 'Tuliskan catatan perbaikan agar pemilik dapat melengkapi data {{ addslashes($selected->nama_kost) }}.', 'Kirim Catatan', 'Menunggu Verifikasi')"
                            class="px-5 py-2.5 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                            Kembalikan untuk Perbaikan
                        </button>

                        <form action="{{ route('admin.kost.setuju', $selected->id_kost) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full px-6 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                &#10003; Setujui
                            </button>
                        </form>
                    @elseif($selected->status_verifikasi === 'Terverifikasi')
                        <button type="button" onclick="openKembalikanModal('Cabut verifikasi kost ini?', '{{ addslashes($selected->nama_kost) }} akan kembali berstatus Perlu Perbaikan, otomatis berhenti tayang, dan pemilik menerima notifikasi.', 'Cabut Verifikasi', 'Terverifikasi')"
                            class="px-5 py-2.5 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                            Cabut Verifikasi
                        </button>
                        <a href="{{ route('admin.kost.detail', $selected->id_kost) }}"
                            class="px-5 py-2.5 rounded-xl border border-cream-200 bg-white text-stone-700 text-xs font-semibold hover:bg-cream-100 transition text-center">
                            Lihat Detail Kost
                        </a>
                    @else
                        <button type="button" onclick="openKembalikanModal('Ubah catatan perbaikan', 'Catatan baru akan terlihat oleh pemilik di halaman kostnya.', 'Simpan Catatan', 'Perlu Perbaikan', '{{ addslashes($selected->catatan_admin ?? '') }}')"
                            class="px-5 py-2.5 rounded-xl border border-cream-200 bg-white text-stone-700 text-xs font-semibold hover:bg-cream-100 transition">
                            Ubah Catatan
                        </button>
                        <form action="{{ route('admin.kost.setuju', $selected->id_kost) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full px-6 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                &#10003; Setujui &amp; Tayangkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Modal Kembalikan / Cabut Verifikasi / Ubah Catatan -->
            <div id="kembalikanModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
                <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
                    <h3 id="km-title" class="font-serif text-xl font-bold text-stone-900">Kembalikan untuk Perbaikan</h3>
                    <p id="km-desc" class="text-xs text-stone-500 mt-1 mb-4">Tuliskan catatan perbaikan agar pemilik dapat melengkapi data {{ $selected->nama_kost }}.</p>

                    <form action="{{ route('admin.kost.kembalikan', $selected->id_kost) }}" method="POST">
                        @csrf
                        <input type="hidden" name="redirect_status" id="km-redirect" value="{{ $activeStatus ?? 'Menunggu Verifikasi' }}">
                        <textarea id="km-textarea" name="catatan_admin" rows="4" required placeholder="Contoh: Mohon perbarui foto kamar dan tambahkan tautan Google Maps yang valid."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-xs focus:outline-none focus:ring-2 focus:ring-earth-600/30 focus:border-earth-600 mb-4"></textarea>

                        <div class="flex justify-end gap-2.5">
                            <button type="button" onclick="closeKembalikanModal()" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
                            <button id="km-submit" type="submit" class="px-4 py-2 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Kirim Catatan</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function openKembalikanModal(title, desc, btnLabel, redirectStatus, initialNote = '') {
                    document.getElementById('km-title').textContent = title;
                    document.getElementById('km-desc').textContent = desc;
                    document.getElementById('km-submit').textContent = btnLabel;
                    document.getElementById('km-redirect').value = redirectStatus || 'Menunggu Verifikasi';
                    document.getElementById('km-textarea').value = initialNote;
                    const m = document.getElementById('kembalikanModal');
                    m.classList.remove('hidden');
                    m.classList.add('flex');
                }
                function closeKembalikanModal() {
                    const m = document.getElementById('kembalikanModal');
                    m.classList.add('hidden');
                    m.classList.remove('flex');
                }
            </script>
        @endif
    </div>
@endif
@endsection
