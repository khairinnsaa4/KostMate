@extends('layouts.dashboard')

@section('title', 'Detail Booking — KostMate')
@section('breadcrumb')
    Pemilik Kost / <a href="{{ route('pemilik.bookings') }}" class="hover:underline">Booking Masuk</a> / <strong class="text-stone-800">Detail</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
@php
    $kost = $booking->kamar->kost ?? null;
    $kamar = $booking->kamar ?? null;
    $durasiBulan = (int) preg_replace('/\D+/', '', (string) $booking->durasi_sewa);
    if ($durasiBulan <= 0) $durasiBulan = 1;
    $estimasiTotal = ($kamar?->harga_sewa ?? 0) * $durasiBulan;

    $statusBadge = match($booking->status_booking) {
        'Dikonfirmasi' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'Menunggu Konfirmasi' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'Ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
        default => 'bg-stone-100 text-stone-600 border border-stone-200',
    };

    $waNumber = preg_replace('/\D+/', '', (string) $booking->no_hp_penyewa);
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
@endphp

<div class="mb-6">
    <a href="{{ route('pemilik.bookings') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-500 hover:text-stone-800 transition mb-3">
        &larr; Kembali ke Booking Masuk
    </a>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-3xl font-bold text-stone-900">Detail Booking</h1>
            <p class="text-sm text-stone-500 mt-1">Pengajuan dari {{ $booking->nama_penyewa }}</p>
        </div>
        <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
            &bull; {{ $booking->status_booking }}
        </span>
    </div>
</div>

@if($booking->status_booking === 'Menunggu Konfirmasi')
    <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-amber-900">Menunggu konfirmasimu</p>
            <p class="text-xs text-amber-700 mt-0.5">Terima atau tolak booking ini. Menerima akan mengurangi kamar tersedia sebanyak satu.</p>
        </div>
    </div>
@elseif($booking->status_booking === 'Dikonfirmasi')
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-emerald-900">Booking dikonfirmasi &middot; {{ $booking->updated_at->format('d M Y') }}</p>
            <p class="text-xs text-emerald-700 mt-0.5">Mahasiswa sudah diberi tahu. Pembayaran dilakukan langsung antara kamu dan penyewa.</p>
        </div>
    </div>
@elseif($booking->status_booking === 'Ditolak')
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4">
        <p class="text-sm font-semibold text-rose-900">Booking ditolak</p>
        <p class="text-xs text-rose-700 mt-0.5">Pengajuan booking ini telah ditolak.</p>
    </div>
@else
    <div class="mb-6 rounded-2xl bg-stone-100 border border-stone-200 px-5 py-4">
        <p class="text-sm font-semibold text-stone-800">Booking dibatalkan</p>
        <p class="text-xs text-stone-600 mt-0.5">Pengajuan booking ini telah dibatalkan oleh penyewa.</p>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-cream-200 p-6 sm:p-7">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-5">Data Penyewa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">NAMA LENGKAP</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->nama_penyewa }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">WHATSAPP / HP</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->no_hp_penyewa }}</p>
                </div>
                @if($booking->mahasiswa)
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">EMAIL AKUN</p>
                        <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->mahasiswa->email }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6 sm:p-7">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-5">Detail Pengajuan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">KOST</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $kost->nama_kost ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">TIPE KAMAR</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $kamar->tipe_kamar ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">TANGGAL MASUK</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->tanggal_masuk->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">DURASI SEWA</p>
                    <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->durasi_sewa }}</p>
                </div>
            </div>
            <div class="mt-6 pt-5 border-t border-cream-200 flex items-center justify-between">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">ESTIMASI TOTAL</p>
                <p class="font-serif text-2xl font-bold text-stone-900">Rp {{ number_format($estimasiTotal, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-cream-200 p-6 space-y-3">
        <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">TINDAKAN</p>
        @if($booking->status_booking === 'Menunggu Konfirmasi')
            <button type="button" onclick="openTerimaDetailModal()"
                class="w-full py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                &#10003; Terima Booking
            </button>
            <form action="{{ route('pemilik.booking.tolak', $booking->id_booking) }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                    &#10005; Tolak Booking
                </button>
            </form>
        @endif
        <button type="button" onclick="openHubungiPenyewaModal()"
            class="w-full py-2.5 rounded-xl border border-cream-200 bg-white text-stone-800 text-xs font-semibold hover:bg-cream-100 transition">
            Hubungi Penyewa
        </button>
    </div>
</div>

<!-- Modal Terima Booking -->
<div id="terimaDetailModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="font-serif text-lg font-bold text-stone-900">Terima booking {{ explode(' ', $booking->nama_penyewa)[0] }}?</h3>
        <p class="text-xs text-stone-500 mt-2 mb-6">{{ $kamar->tipe_kamar ?? 'Kamar' }} tersedia berkurang 1. Penyewa akan mendapat notifikasi dan dapat menghubungimu.</p>
        <form action="{{ route('pemilik.booking.terima', $booking->id_booking) }}" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeTerimaDetailModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Ya, Terima</button>
        </form>
    </div>
</div>

<!-- Modal Hubungi Penyewa -->
<div id="hubungiPenyewaModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Hubungi {{ explode(' ', $booking->nama_penyewa)[0] }}</h3>
        <p class="text-xs text-stone-500 mt-1">Hubungi penyewa lewat WhatsApp atau telepon.</p>
        <div class="mt-5 divide-y divide-cream-100 text-xs text-left border-t border-b border-cream-100">
            <div class="py-3 flex items-center justify-between">
                <span class="text-stone-500">Nama</span>
                <strong class="text-stone-900">{{ $booking->nama_penyewa }}</strong>
            </div>
            <div class="py-3 flex items-center justify-between">
                <span class="text-stone-500">WhatsApp / HP</span>
                <strong class="text-stone-900">{{ $booking->no_hp_penyewa }}</strong>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 mt-5">
            <button type="button" onclick="closeHubungiPenyewaModal()" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Tutup</button>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
               class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 text-center">
                Buka WhatsApp
            </a>
        </div>
    </div>
</div>

<script>
    function openTerimaDetailModal() {
        const m = document.getElementById('terimaDetailModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeTerimaDetailModal() {
        const m = document.getElementById('terimaDetailModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openHubungiPenyewaModal() {
        const m = document.getElementById('hubungiPenyewaModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeHubungiPenyewaModal() {
        const m = document.getElementById('hubungiPenyewaModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
