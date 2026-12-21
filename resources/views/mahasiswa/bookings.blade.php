@extends('layouts.dashboard')

@section('title', 'Riwayat Booking — KostMate')
@section('breadcrumb')
    Mahasiswa / <strong class="text-stone-800">Riwayat Booking</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Riwayat Booking</h1>
    <p class="text-sm text-stone-500 mt-1">Pantau status pengajuan booking kost kamu.</p>
</div>

    @if($bookings->isEmpty())
        <div class="bg-white rounded-2xl border border-cream-200 p-10 text-center">
            <p class="text-stone-600 text-sm">Anda belum memiliki riwayat booking.</p>
            <a href="{{ route('home') }}" class="inline-block mt-3 px-4 py-2 rounded-xl bg-earth-600 text-white text-sm font-semibold">Cari Kost Sekarang</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($bookings as $booking)
                <div class="bg-white rounded-2xl border border-cream-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @php
                                $badgeClass = match($booking->status_booking) {
                                    'Dikonfirmasi' => 'bg-emerald-50 text-emerald-700',
                                    'Ditolak' => 'bg-red-50 text-red-700',
                                    'Dibatalkan' => 'bg-stone-100 text-stone-600',
                                    default => 'bg-amber-50 text-amber-700',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-semibold {{ $badgeClass }}">
                                {{ $booking->status_booking }}
                            </span>
                            <span class="text-xs text-stone-400">
                                Dibooking {{ $booking->waktu_booking->format('d M Y, H:i') }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-stone-800">
                            {{ $booking->kamar->kost->nama_kost ?? '-' }} — {{ $booking->kamar->tipe_kamar ?? '-' }}
                        </h3>
                        <p class="text-xs text-stone-500 mt-1">
                            Masuk: <strong>{{ $booking->tanggal_masuk->format('d M Y') }}</strong> &bull;
                            Durasi: <strong>{{ $booking->durasi_sewa }}</strong> &bull;
                            Penyewa: {{ $booking->nama_penyewa }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($booking->status_booking === 'Menunggu Konfirmasi')
                            <form action="{{ route('mahasiswa.booking.cancel', $booking->id_booking) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 rounded-xl border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-50 transition">
                                    Batalkan Booking
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
