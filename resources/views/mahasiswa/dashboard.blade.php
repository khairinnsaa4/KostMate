@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa — KostMate')
@section('breadcrumb')
    Mahasiswa / <strong class="text-stone-800">Dashboard</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Halo, {{ explode(' ', auth()->user()->nama)[0] }} 👋</h1>
        <p class="text-sm text-stone-500 mt-1">Ringkasan aktivitas pencarian &amp; booking kost kamu.</p>
    </div>
    <a href="{{ route('kost.cari') }}" class="px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
        Cari Kost Sekarang
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <a href="{{ route('mahasiswa.bookings') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['total'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Total booking &rarr;</div>
    </a>
    <a href="{{ route('mahasiswa.bookings') }}" class="block bg-earth-700 text-white rounded-2xl p-5 hover:bg-earth-800 hover:shadow-sm transition">
        <div class="text-3xl font-bold">{{ $stats['menunggu'] }}</div>
        <div class="text-xs text-cream-200 mt-1">Menunggu konfirmasi &rarr;</div>
    </a>
    <a href="{{ route('mahasiswa.bookings') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['dikonfirmasi'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Dikonfirmasi &rarr;</div>
    </a>
</div>

<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
    <div class="px-6 py-4 border-b border-cream-200 flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold text-stone-900">Booking Terbaru</h2>
        <a href="{{ route('mahasiswa.bookings') }}" class="text-xs font-semibold text-earth-700 hover:underline">Lihat semua</a>
    </div>
    <table class="min-w-[640px] w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3">KOST &amp; KAMAR</th>
                <th class="px-6 py-3">TANGGAL MASUK</th>
                <th class="px-6 py-3">DURASI</th>
                <th class="px-6 py-3">STATUS</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @forelse($bookings->take(5) as $booking)
                <tr>
                    <td class="px-6 py-4">
                        <strong class="text-stone-900 block">{{ $booking->kamar->kost->nama_kost ?? '-' }}</strong>
                        <span class="text-xs text-stone-400">{{ $booking->kamar->tipe_kamar ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->tanggal_masuk->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->durasi_sewa }}</td>
                    <td class="px-6 py-4">
                        @php
                            $bClass = match($booking->status_booking) {
                                'Dikonfirmasi' => 'bg-emerald-50 text-emerald-700',
                                'Ditolak' => 'bg-red-50 text-red-700',
                                'Dibatalkan' => 'bg-stone-100 text-stone-600',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $bClass }}">&bull; {{ $booking->status_booking }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-stone-400 text-xs">Belum ada booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
