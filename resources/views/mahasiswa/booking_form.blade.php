@extends('layouts.app')

@section('title', 'Ajukan Booking — KostMate')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-8">
<div class="mb-4">
    <a href="{{ route('kost.show', $kamar->kost->id_kost) }}" class="text-xs text-stone-500 hover:text-earth-700">&larr; Kembali ke detail kost</a>
</div>

<div class="mb-6">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Ajukan Booking</h1>
    <p class="text-sm text-stone-500 mt-1">Lengkapi data untuk mengajukan booking ke pemilik.</p>
</div>

<!-- Stepper -->
<div class="flex items-center gap-4 text-xs mb-8">
    <div class="flex items-center gap-2 text-emerald-700 font-semibold">
        <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center">&#10003;</span>
        <span>Pilih kamar</span>
    </div>
    <div class="h-px w-10 bg-cream-200"></div>
    <div class="flex items-center gap-2 text-stone-900 font-bold">
        <span class="w-6 h-6 rounded-full bg-earth-600 text-white flex items-center justify-center">2</span>
        <span>Isi data</span>
    </div>
    <div class="h-px w-10 bg-cream-200"></div>
    <div class="flex items-center gap-2 text-stone-400">
        <span class="w-6 h-6 rounded-full bg-cream-100 border border-cream-200 flex items-center justify-center">3</span>
        <span>Menunggu konfirmasi</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Left: Form Data Penyewa -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-cream-200 p-6">
        <h2 class="font-serif text-lg font-bold text-stone-900">Data Penyewa</h2>
        <p class="text-xs text-stone-500 mt-0.5 mb-5">Isi data sesuai orang yang akan menempati kamar.</p>

        <form id="bookingForm" action="{{ route('mahasiswa.booking.store', $kamar->id_kamar) }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Tanggal masuk</label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Durasi sewa</label>
                    <div class="grid grid-cols-3 p-1 rounded-xl bg-cream-100 border border-cream-200">
                        @foreach([3 => '3 bln', 6 => '6 bln', 12 => '12 bln'] as $months => $label)
                            <label class="cursor-pointer">
                                <input type="radio" name="durasi_sewa" value="{{ $months }} bulan" data-months="{{ $months }}"
                                    class="peer sr-only durasi-radio" {{ $months === 6 ? 'checked' : '' }}>
                                <span class="block text-center py-2 rounded-lg text-xs font-semibold text-stone-600 peer-checked:bg-white peer-checked:text-stone-900 peer-checked:shadow-sm transition">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nama penyewa</label>
                <input type="text" name="nama_penyewa" value="{{ old('nama_penyewa', auth()->user()->nama) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nomor HP penyewa</label>
                <input type="text" name="no_hp_penyewa" value="{{ old('no_hp_penyewa', auth()->user()->no_hp) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                <span class="text-[11px] text-stone-400 mt-1 block">Pemilik akan menghubungi nomor ini untuk konfirmasi.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Catatan untuk pemilik (opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Contoh: saya ingin kamar yang dekat tangga..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm"></textarea>
            </div>

            <div class="p-3.5 rounded-xl bg-cream-100 text-xs text-stone-600">
                Kamar belum dipesan sampai pemilik mengonfirmasi. Pembayaran dilakukan langsung dengan pemilik, di luar sistem.
            </div>

            <div class="flex items-center gap-3 pt-2">
                <a href="{{ route('kost.show', $kamar->kost->id_kost) }}" class="px-5 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100">
                    Kembali
                </a>
                <button type="button" onclick="openKonfirmasiBookingModal()" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                    Ajukan Booking
                </button>
            </div>
        </form>
    </div>

    <!-- Right: Ringkasan Kost -->
    <aside class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
        @if($kamar->kost->foto_utama)
            <img src="{{ $kamar->kost->foto_utama->url }}" alt="{{ $kamar->kost->nama_kost }}" class="w-full h-44 object-cover">
        @endif
        <div class="p-5 space-y-4">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-cream-100 text-earth-700 text-[11px] font-semibold mb-1.5">
                    Kost {{ $kamar->kost->tipe_kost }}
                </span>
                <h3 class="font-serif text-lg font-bold text-stone-900">{{ $kamar->kost->nama_kost }}</h3>
                <p class="text-xs text-stone-500">Kec. {{ $kamar->kost->kecamatan }}</p>
            </div>

            <div class="pt-3 border-t border-cream-100 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-stone-500">Tipe kamar</span>
                    <strong class="text-stone-800">{{ $kamar->tipe_kamar }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Harga sewa</span>
                    <strong class="text-stone-800">Rp {{ number_format($kamar->harga_sewa, 0, ',', '.') }} / bulan</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-500">Durasi</span>
                    <strong id="summary-durasi" class="text-stone-800">6 bulan</strong>
                </div>
            </div>

            <div class="pt-3 border-t border-cream-100 flex items-center justify-between">
                <span class="text-xs text-stone-500">Estimasi total</span>
                <strong id="summary-total" class="font-serif text-xl font-bold text-stone-900">
                    Rp {{ number_format($kamar->harga_sewa * 6, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </aside>
</div>
</div>

<!-- Modal Konfirmasi Booking -->
<div id="konfirmasiBookingModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Ajukan booking ini?</h3>
        <p id="konfirmasiBookingText" class="text-xs text-stone-500 mt-2 leading-relaxed"></p>
        <div class="grid grid-cols-2 gap-3 mt-6">
            <button type="button" onclick="closeKonfirmasiBookingModal()" class="py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50 transition">
                Periksa Lagi
            </button>
            <button type="button" onclick="document.getElementById('bookingForm').submit()" class="py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                Ya, Ajukan
            </button>
        </div>
    </div>
</div>

<!-- Modal Booking Berhasil -->
@if(session('booking_success'))
<div id="suksesBookingModal" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h3 class="font-serif text-xl font-bold text-stone-900">Booking berhasil diajukan</h3>
        <p class="text-xs text-stone-500 mt-2 leading-relaxed">
            Status booking kamu: <strong class="text-stone-700">Menunggu Konfirmasi</strong>. Pemilik akan memproses pengajuanmu.
        </p>
        <a href="{{ route('mahasiswa.bookings') }}" class="block w-full mt-6 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
            Lihat Status Booking
        </a>
    </div>
</div>
@endif

<script>
    const hargaPerBulan = {{ (int) $kamar->harga_sewa }};
    document.querySelectorAll('.durasi-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            const months = parseInt(radio.dataset.months, 10);
            document.getElementById('summary-durasi').textContent = months + ' bulan';
            document.getElementById('summary-total').textContent = 'Rp ' + (hargaPerBulan * months).toLocaleString('id-ID');
        });
    });

    function openKonfirmasiBookingModal() {
        const form = document.getElementById('bookingForm');
        if (!form.reportValidity()) return;
        const tgl = form.querySelector('[name="tanggal_masuk"]').value;
        const durasi = form.querySelector('.durasi-radio:checked')?.value || '6 bulan';
        const formattedDate = tgl ? new Date(tgl).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '';
        document.getElementById('konfirmasiBookingText').textContent =
            '{{ $kamar->kost->nama_kost }} · {{ $kamar->tipe_kamar }} · ' + durasi + ' mulai ' + formattedDate + '. Pemilik akan menghubungi nomormu untuk konfirmasi.';
        const m = document.getElementById('konfirmasiBookingModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function closeKonfirmasiBookingModal() {
        const m = document.getElementById('konfirmasiBookingModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
</script>
@endsection
