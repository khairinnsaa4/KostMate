@extends('layouts.dashboard')

@section('title', 'Booking Masuk — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Booking Masuk</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Booking Masuk</h1>
    <p class="text-sm text-stone-500 mt-1">Terima atau tolak pengajuan booking dari mahasiswa.</p>
</div>

@php
    $tabCounts = [
        'semua' => $bookings->count(),
        'Menunggu Konfirmasi' => $bookings->where('status_booking', 'Menunggu Konfirmasi')->count(),
        'Dikonfirmasi' => $bookings->where('status_booking', 'Dikonfirmasi')->count(),
        'Ditolak' => $bookings->where('status_booking', 'Ditolak')->count(),
        'Dibatalkan' => $bookings->where('status_booking', 'Dibatalkan')->count(),
    ];
    $tabs = [
        ['key' => 'semua', 'label' => 'Semua'],
        ['key' => 'Menunggu Konfirmasi', 'label' => 'Menunggu'],
        ['key' => 'Dikonfirmasi', 'label' => 'Dikonfirmasi'],
        ['key' => 'Ditolak', 'label' => 'Ditolak'],
        ['key' => 'Dibatalkan', 'label' => 'Dibatalkan'],
    ];
@endphp

<!-- Status Tabs -->
<div class="flex flex-wrap items-center gap-6 border-b border-cream-200 mb-5 text-xs">
    @foreach($tabs as $t)
        <button type="button" onclick="filterPemilikBookingTab('{{ $t['key'] }}')"
            data-tab="{{ $t['key'] }}"
            class="pemilik-booking-tab pb-3 flex items-center gap-2 border-b-2 transition font-semibold {{ $loop->first ? 'border-earth-600 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-800' }}">
            <span>{{ $t['label'] }}</span>
            <span class="px-2 py-0.5 rounded-full text-[11px] bg-cream-100 text-stone-600">{{ $tabCounts[$t['key']] }}</span>
        </button>
    @endforeach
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
                <tr class="pemilik-booking-row hover:bg-cream-50/50 transition" data-status="{{ $booking->status_booking }}">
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
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-2">
                            <a href="{{ route('pemilik.booking.show', $booking->id_booking) }}"
                               class="px-3 py-1.5 rounded-lg border border-cream-200 bg-white text-xs font-semibold text-stone-700 hover:bg-cream-100 transition">
                                Detail
                            </a>
                            @if($booking->status_booking === 'Menunggu Konfirmasi')
                                <button type="button"
                                    onclick="openTerimaModal('{{ route('pemilik.booking.terima', $booking->id_booking) }}', '{{ addslashes($booking->nama_penyewa) }}', '{{ addslashes($booking->kamar->tipe_kamar ?? 'Kamar') }}')"
                                    class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100">
                                    &#10003; Terima
                                </button>
                                <form action="{{ route('pemilik.booking.tolak', $booking->id_booking) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                        &#10005; Tolak
                                    </button>
                                </form>
                            @endif
                        </div>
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

<!-- Modal Konfirmasi Terima Booking -->
<div id="terimaBookingModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 id="tb-title" class="font-serif text-lg font-bold text-stone-900">Terima booking?</h3>
        <p id="tb-desc" class="text-xs text-stone-500 mt-2 mb-6">Kamar tersedia berkurang 1. Penyewa akan mendapat notifikasi dan dapat menghubungimu.</p>
        <form id="terimaBookingForm" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeTerimaModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Ya, Terima</button>
        </form>
    </div>
</div>

<script>
    function filterPemilikBookingTab(status) {
        document.querySelectorAll('.pemilik-booking-tab').forEach(btn => {
            const active = btn.dataset.tab === status;
            btn.classList.toggle('border-earth-600', active);
            btn.classList.toggle('text-stone-900', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-stone-500', !active);
        });
        document.querySelectorAll('.pemilik-booking-row').forEach(row => {
            row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
        });
    }

    function openTerimaModal(url, namaPenyewa, tipeKamar) {
        document.getElementById('terimaBookingForm').action = url;
        document.getElementById('tb-title').textContent = 'Terima booking ' + namaPenyewa + '?';
        document.getElementById('tb-desc').textContent = tipeKamar + ' tersedia berkurang 1. Penyewa akan mendapat notifikasi dan dapat menghubungimu.';
        const m = document.getElementById('terimaBookingModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function closeTerimaModal() {
        const m = document.getElementById('terimaBookingModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
