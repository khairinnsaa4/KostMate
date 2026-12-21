@extends('layouts.dashboard')

@section('title', 'Riwayat Booking — KostMate')
@section('breadcrumb')
    Mahasiswa / <strong class="text-stone-800">Riwayat Booking</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
<div class="mb-6">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Riwayat Booking</h1>
    <p class="text-sm text-stone-500 mt-1">Pantau status pengajuan booking kost kamu.</p>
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
        <button type="button" onclick="filterBookingTab('{{ $t['key'] }}')"
            data-tab="{{ $t['key'] }}"
            class="booking-tab pb-3 flex items-center gap-2 border-b-2 transition font-semibold {{ $loop->first ? 'border-earth-600 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-800' }}">
            <span>{{ $t['label'] }}</span>
            <span class="px-2 py-0.5 rounded-full text-[11px] bg-cream-100 text-stone-600">{{ $tabCounts[$t['key']] }}</span>
        </button>
    @endforeach
</div>

@if($bookings->isEmpty())
    <div class="bg-white rounded-2xl border border-cream-200 p-12 text-center">
        <p class="text-stone-600 text-sm">Anda belum memiliki riwayat booking.</p>
        <a href="{{ route('kost.cari') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
            Cari Kost Sekarang
        </a>
    </div>
@else
    <div class="bg-white rounded-2xl border border-cream-200 overflow-hidden mb-5">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3.5">KOST</th>
                    <th class="px-6 py-3.5">TANGGAL BOOKING</th>
                    <th class="px-6 py-3.5">TANGGAL MASUK</th>
                    <th class="px-6 py-3.5">DURASI</th>
                    <th class="px-6 py-3.5">STATUS</th>
                    <th class="px-6 py-3.5 text-right">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cream-100">
                @foreach($bookings as $booking)
                    @php
                        $badgeClass = match($booking->status_booking) {
                            'Dikonfirmasi' => 'bg-emerald-50 text-emerald-700',
                            'Ditolak' => 'bg-red-50 text-red-700',
                            'Dibatalkan' => 'bg-stone-100 text-stone-500',
                            default => 'bg-amber-50 text-amber-700',
                        };
                    @endphp
                    <tr class="booking-row hover:bg-cream-50/50 transition" data-status="{{ $booking->status_booking }}">
                        <td class="px-6 py-4">
                            <strong class="text-stone-900 block">{{ $booking->kamar->kost->nama_kost ?? '-' }}</strong>
                            <span class="text-xs text-stone-400">{{ $booking->kamar->tipe_kamar ?? $booking->kamar->nama_tipe ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->waktu_booking->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->tanggal_masuk->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-xs text-stone-600">{{ $booking->durasi_sewa }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                &bull; {{ $booking->status_booking }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                            <button type="button"
                                onclick="openBookingDetail({{ json_encode([
                                    'kost' => $booking->kamar->kost->nama_kost ?? '-',
                                    'kamar' => $booking->kamar->tipe_kamar ?? $booking->kamar->nama_tipe ?? '-',
                                    'tgl_booking' => $booking->waktu_booking->format('d M Y'),
                                    'tgl_masuk' => $booking->tanggal_masuk->format('d M Y'),
                                    'durasi' => $booking->durasi_sewa,
                                    'penyewa' => $booking->nama_penyewa,
                                    'hp' => $booking->no_hp_penyewa,
                                    'status' => $booking->status_booking,
                                    'kost_url' => $booking->kamar->kost ? route('kost.show', $booking->kamar->kost->id_kost) : '#',
                                ]) }})"
                                class="px-3.5 py-1.5 rounded-lg border border-cream-200 bg-white text-xs font-semibold text-stone-800 hover:bg-cream-100 transition">
                                Detail
                            </button>
                            @if($booking->status_booking === 'Menunggu Konfirmasi')
                                <button type="button"
                                    onclick="openCancelModal('{{ route('mahasiswa.booking.cancel', $booking->id_booking) }}', '{{ addslashes($booking->kamar->kost->nama_kost ?? 'kost ini') }}')"
                                    class="px-3.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                                    Batalkan
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Info Callout -->
    <div class="bg-amber-50/70 border border-amber-200/60 rounded-2xl px-5 py-4 flex items-start gap-3 text-xs text-earth-800">
        <svg class="w-4 h-4 text-earth-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
        </svg>
        <p>Pembatalan hanya dapat dilakukan saat status masih <strong>Menunggu Konfirmasi</strong>.</p>
    </div>
@endif

<!-- Modal Detail Booking -->
<div id="bookingDetailModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-cream-200">
            <h3 class="font-serif text-xl font-bold text-stone-900">Detail Booking</h3>
            <button type="button" onclick="closeBookingModals()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100">&times;</button>
        </div>
        <div class="py-4 divide-y divide-cream-100 text-xs">
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Kost</span><strong id="bd-kost" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Kamar</span><strong id="bd-kamar" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Status</span><strong id="bd-status" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Tanggal Booking</span><strong id="bd-tgl-booking" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Tanggal Masuk</span><strong id="bd-tgl-masuk" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Durasi</span><strong id="bd-durasi" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">Nama Penyewa</span><strong id="bd-penyewa" class="text-stone-900"></strong></div>
            <div class="py-2.5 flex justify-between"><span class="text-stone-500">No. HP</span><strong id="bd-hp" class="text-stone-900"></strong></div>
        </div>
        <div class="flex gap-3 pt-2">
            <button type="button" onclick="closeBookingModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Tutup</button>
            <a id="bd-link" href="#" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 text-center">Lihat Kost</a>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Batal Booking -->
<div id="cancelBookingModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>
        <h3 class="font-serif text-lg font-bold text-stone-900">Batalkan booking?</h3>
        <p id="cb-desc" class="text-xs text-stone-500 mt-2 mb-6">Booking Anda akan dibatalkan dan statusnya tidak dapat dikembalikan.</p>
        <form id="cancelBookingForm" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeBookingModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Kembali</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Ya, Batalkan</button>
        </form>
    </div>
</div>

<script>
    function filterBookingTab(status) {
        document.querySelectorAll('.booking-tab').forEach(btn => {
            const active = btn.dataset.tab === status;
            btn.classList.toggle('border-earth-600', active);
            btn.classList.toggle('text-stone-900', active);
            btn.classList.toggle('border-transparent', !active);
            btn.classList.toggle('text-stone-500', !active);
        });
        document.querySelectorAll('.booking-row').forEach(row => {
            row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
        });
    }

    function closeBookingModals() {
        ['bookingDetailModal', 'cancelBookingModal'].forEach(id => {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        });
    }

    function openBookingDetail(b) {
        closeBookingModals();
        document.getElementById('bd-kost').textContent = b.kost;
        document.getElementById('bd-kamar').textContent = b.kamar;
        document.getElementById('bd-status').textContent = b.status;
        document.getElementById('bd-tgl-booking').textContent = b.tgl_booking;
        document.getElementById('bd-tgl-masuk').textContent = b.tgl_masuk;
        document.getElementById('bd-durasi').textContent = b.durasi;
        document.getElementById('bd-penyewa').textContent = b.penyewa;
        document.getElementById('bd-hp').textContent = b.hp;
        document.getElementById('bd-link').href = b.kost_url;
        const m = document.getElementById('bookingDetailModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function openCancelModal(url, namaKost) {
        closeBookingModals();
        document.getElementById('cancelBookingForm').action = url;
        document.getElementById('cb-desc').textContent = 'Pengajuan booking untuk ' + namaKost + ' akan dibatalkan.';
        const m = document.getElementById('cancelBookingModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
</script>
@endsection
