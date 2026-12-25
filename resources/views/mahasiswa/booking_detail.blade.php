@extends('layouts.dashboard')

@section('title', 'Detail Booking — KostMate')
@section('breadcrumb')
    Mahasiswa / <a href="{{ route('mahasiswa.bookings') }}" class="hover:underline">Riwayat Booking</a> / <strong class="text-stone-800">Detail</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
@php
    $kost = $booking->kamar->kost ?? null;
    $kamar = $booking->kamar ?? null;
    $pemilik = $kost?->pemilik;
    $coverFoto = $kost?->foto_utama?->url;

    $durasiBulan = (int) preg_replace('/\D+/', '', (string) $booking->durasi_sewa);
    if ($durasiBulan <= 0) {
        $durasiBulan = 1;
    }
    $estimasiTotal = ($kamar?->harga_sewa ?? 0) * $durasiBulan;

    $statusBadge = match($booking->status_booking) {
        'Dikonfirmasi' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        'Menunggu Konfirmasi' => 'bg-amber-50 text-amber-800 border border-amber-200',
        'Ditolak' => 'bg-rose-50 text-rose-700 border border-rose-200',
        default => 'bg-stone-100 text-stone-600 border border-stone-200',
    };

    $waNumber = preg_replace('/\D+/', '', (string) ($pemilik?->no_hp ?? ''));
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }
@endphp

<div class="mb-6">
    <a href="{{ route('mahasiswa.bookings') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-stone-500 hover:text-stone-800 transition mb-3">
        &larr; Kembali ke Riwayat Booking
    </a>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-serif text-3xl font-bold text-stone-900">Detail Booking</h1>
        <span class="px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
            &bull; {{ $booking->status_booking }}
        </span>
    </div>
</div>

@if($booking->status_booking === 'Dikonfirmasi')
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-emerald-900">Booking dikonfirmasi pemilik</p>
            <p class="text-xs text-emerald-700 mt-0.5">Hubungi pemilik untuk mengatur kedatangan dan pembayaran langsung di lokasi.</p>
        </div>
    </div>
@elseif($booking->status_booking === 'Menunggu Konfirmasi')
    <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-200 px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-amber-900">Menunggu konfirmasi pemilik</p>
            <p class="text-xs text-amber-700 mt-0.5">Pengajuan booking kamu sedang ditinjau oleh pemilik kost.</p>
        </div>
    </div>
@elseif($booking->status_booking === 'Ditolak')
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-5 py-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        <div>
            <p class="text-sm font-semibold text-rose-900">Booking ditolak pemilik</p>
            <p class="text-xs text-rose-700 mt-0.5">Silakan cari kamar atau kost lain yang tersedia.</p>
        </div>
    </div>
@else
    <div class="mb-6 rounded-2xl bg-stone-100 border border-stone-200 px-5 py-4 flex items-start gap-3">
        <div>
            <p class="text-sm font-semibold text-stone-800">Booking dibatalkan</p>
            <p class="text-xs text-stone-600 mt-0.5">Pengajuan booking ini telah dibatalkan.</p>
        </div>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-cream-200 p-6 sm:p-7">
        <h2 class="font-serif text-lg font-bold text-stone-900 mb-6">Detail Pengajuan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8">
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
                <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->tanggal_masuk->translatedFormat('d M Y') }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">DURASI SEWA</p>
                <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->durasi_sewa }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">NAMA PENYEWA</p>
                <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->nama_penyewa }}</p>
            </div>
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">NOMOR HP</p>
                <p class="text-sm font-medium text-stone-900 mt-1">{{ $booking->no_hp_penyewa }}</p>
            </div>
        </div>

        <div class="mt-7 pt-6 border-t border-cream-200">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">ESTIMASI TOTAL</p>
            <p class="font-serif text-2xl font-bold text-stone-900 mt-1">
                Rp {{ number_format($estimasiTotal, 0, ',', '.') }}
            </p>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
            @if($coverFoto)
                <img src="{{ $coverFoto }}" alt="{{ $kost->nama_kost ?? 'Foto Kost' }}" class="w-full h-44 object-cover">
            @else
                <div class="w-full h-44 bg-cream-100 flex items-center justify-center text-xs text-stone-400">
                    Belum ada foto kost
                </div>
            @endif

            <div class="p-5">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">STATUS</p>
                <div class="mt-2 pb-4 border-b border-cream-200">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusBadge }}">
                        &bull; {{ $booking->status_booking }}
                    </span>
                </div>

                <div class="mt-4 space-y-2.5">
                    @if(in_array($booking->status_booking, ['Menunggu Konfirmasi', 'Dikonfirmasi'], true))
                        @if($waNumber)
                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                Hubungi Pemilik
                            </a>
                        @endif
                        @if($kost)
                            <a href="{{ route('kost.show', $kost->id_kost) }}"
                               class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-stone-800 text-xs font-semibold hover:bg-cream-100 transition">
                                Lihat Halaman Kost
                            </a>
                        @endif
                    @endif
                    @if($booking->status_booking === 'Menunggu Konfirmasi')
                        <button type="button" onclick="openCancelBookingModal()"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition">
                            Batalkan Booking
                        </button>
                    @elseif(in_array($booking->status_booking, ['Ditolak', 'Dibatalkan'], true))
                        <a href="{{ route('kost.cari') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                            Cari Kost Lain
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-5">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-4">RIWAYAT STATUS</p>
            <div class="space-y-4">
                @if($booking->status_booking !== 'Menunggu Konfirmasi')
                    <div class="flex items-start gap-3">
                        <span class="w-2.5 h-2.5 rounded-full mt-1.5 shrink-0 {{ $booking->status_booking === 'Dikonfirmasi' ? 'bg-emerald-600' : ($booking->status_booking === 'Ditolak' ? 'bg-rose-500' : 'bg-stone-400') }}"></span>
                        <div>
                            <p class="text-xs font-semibold text-stone-900">
                                {{ $booking->status_booking === 'Dikonfirmasi' ? 'Dikonfirmasi pemilik' : $booking->status_booking }}
                            </p>
                            <p class="text-[11px] text-stone-500 mt-0.5">{{ $booking->updated_at?->translatedFormat('d M Y') ?? $booking->waktu_booking->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                @endif
                <div class="flex items-start gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-earth-600 mt-1.5 shrink-0"></span>
                    <div>
                        <p class="text-xs font-semibold text-stone-900">Booking diajukan</p>
                        <p class="text-[11px] text-stone-500 mt-0.5">{{ $booking->waktu_booking->translatedFormat('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($booking->status_booking === 'Menunggu Konfirmasi')
    <div id="cancelBookingModal" role="dialog" aria-modal="true" aria-labelledby="cancelBookingTitle" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
            <div class="w-12 h-12 rounded-full bg-red-50 text-red-700 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <h3 id="cancelBookingTitle" class="font-serif text-lg font-bold text-stone-900">Batalkan booking?</h3>
            <p class="text-xs text-stone-500 mt-2 mb-6">Pengajuan booking ini akan dibatalkan dan statusnya tidak dapat dikembalikan.</p>
            <form action="{{ route('mahasiswa.booking.cancel', $booking->id_booking) }}" method="POST" class="flex gap-3">
                @csrf
                <button type="button" onclick="closeCancelBookingModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">
                    Kembali
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">
                    Ya, Batalkan
                </button>
            </form>
        </div>
    </div>

    <script>
        function openCancelBookingModal() {
            const modal = document.getElementById('cancelBookingModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeCancelBookingModal() {
            const modal = document.getElementById('cancelBookingModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endif
@endsection
