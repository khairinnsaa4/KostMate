@extends('layouts.dashboard')

@section('title', 'Booking Masuk — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Booking Masuk</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Booking Masuk</h1>
    <p class="text-sm text-stone-500 mt-1">Terima atau tolak pengajuan booking dari mahasiswa.</p>
</div>

<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
    <table class="min-w-[900px] w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3.5">PENYEWA</th>
                <th class="px-6 py-3.5">TIPE KAMAR</th>
                <th class="px-6 py-3.5">TANGGAL MASUK</th>
                <th class="px-6 py-3.5">DURASI</th>
                <th class="px-6 py-3.5">WAKTU BOOKING</th>
                <th class="px-6 py-3.5">STATUS</th>
                <th class="px-6 py-3.5 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @forelse($bookings as $booking)
                <tr>
                    <td class="px-6 py-4">
                        <strong class="text-stone-900 block">{{ $booking->nama_penyewa }}</strong>
                        <span class="text-xs text-stone-400">{{ $booking->no_hp_penyewa }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-stone-800 block">{{ $booking->kamar->tipe_kamar ?? '-' }}</span>
                        <span class="text-[11px] text-stone-400">{{ $booking->kamar->kost->nama_kost ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->tanggal_masuk->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->durasi_sewa }}</td>
                    <td class="px-6 py-4 text-xs text-stone-500">{{ $booking->waktu_booking->format('d M Y') }}</td>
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
                    <td class="px-6 py-4 text-right">
                        @if($booking->status_booking === 'Menunggu Konfirmasi')
                            <div class="inline-flex gap-2">
                                <form action="{{ route('pemilik.booking.terima', $booking->id_booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100">
                                        &#10003; Terima
                                    </button>
                                </form>
                                <form action="{{ route('pemilik.booking.tolak', $booking->id_booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                        &#10005; Tolak
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-stone-400">Selesai</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-stone-400 text-xs">Belum ada booking masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5 p-4 rounded-xl bg-cream-100 border border-cream-200 text-xs text-stone-600">
    Menerima booking mengurangi jumlah kamar tersedia sebanyak satu. Pembayaran dilakukan langsung antara mahasiswa dan kamu.
</div>
@endsection
