@extends('layouts.dashboard')

@section('title', 'Dashboard Pemilik Kost — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Dashboard</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Halo, {{ explode(' ', auth()->user()->nama)[0] }} 👋</h1>
        <p class="text-sm text-stone-500 mt-1">Ringkasan pengelolaan kost kamu hari ini.</p>
    </div>
    <a href="{{ route('pemilik.kost.create') }}" class="px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
        + Tambah Kost
    </a>
</div>

<!-- 4 Clickable Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">
    <a href="{{ route('pemilik.kosts') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $kosts->count() }}</div>
        <div class="text-xs text-stone-500 mt-1">Total kost dimiliki &rarr;</div>
    </a>
    <a href="{{ route('pemilik.kamar') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $kosts->sum(fn($k) => $k->kamars->sum('jumlah_kamar')) }}</div>
        <div class="text-xs text-stone-500 mt-1">Total kamar &rarr;</div>
    </a>
    <a href="{{ route('pemilik.kamar') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $totalKamarTersedia }}</div>
        <div class="text-xs text-stone-500 mt-1">Kamar tersedia &rarr;</div>
    </a>
    <a href="{{ route('pemilik.bookings') }}" class="block bg-earth-700 text-white rounded-2xl p-5 hover:bg-earth-800 hover:shadow-sm transition">
        <div class="text-3xl font-bold">{{ $bookingMasukCount }}</div>
        <div class="text-xs text-cream-200 mt-1">Booking menunggu konfirmasi &rarr;</div>
    </a>
</div>

<!-- Data Kost Table -->
<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto mb-6">
    <div class="px-6 py-4 border-b border-cream-200 flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold text-stone-900">Data Kost Anda</h2>
    </div>

    <table class="min-w-[900px] w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3">NAMA KOST</th>
                <th class="px-6 py-3">KECAMATAN</th>
                <th class="px-6 py-3">TIPE</th>
                <th class="px-6 py-3">STATUS VERIFIKASI</th>
                <th class="px-6 py-3">STATUS TAYANG</th>
                <th class="px-6 py-3 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @forelse($kosts as $kost)
                <tr>
                    <td class="px-6 py-4 font-bold text-stone-900">{{ $kost->nama_kost }}</td>
                    <td class="px-6 py-4 text-stone-600">{{ $kost->kecamatan }}</td>
                    <td class="px-6 py-4 text-stone-600">{{ $kost->tipe_kost }}</td>
                    <td class="px-6 py-4">
                        @php
                            $vClass = match($kost->status_verifikasi) {
                                'Terverifikasi' => 'bg-emerald-50 text-emerald-700',
                                'Perlu Perbaikan' => 'bg-red-50 text-red-700',
                                default => 'bg-amber-50 text-amber-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $vClass }}">&bull; {{ $kost->status_verifikasi }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('pemilik.kost.toggle_tayang', $kost->id_kost) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            <button type="submit" class="w-10 h-5 rounded-full transition relative {{ $kost->status_tayang === 'Tayang' ? 'bg-earth-600' : 'bg-stone-200' }}">
                                <span class="block w-4 h-4 rounded-full bg-white shadow transform transition {{ $kost->status_tayang === 'Tayang' ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('kost.show', $kost->id_kost) }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100">Detail</a>
                        <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}" class="px-3 py-1.5 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-stone-400 text-xs">Belum ada kost. Klik "+ Tambah Kost" untuk memulai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@foreach($kosts->where('status_verifikasi', 'Perlu Perbaikan') as $revisi)
    <div class="mb-3 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl text-xs flex items-center justify-between">
        <span><strong>{{ $revisi->nama_kost }} perlu perbaikan.</strong> {{ $revisi->catatan_admin }}</span>
        <a href="{{ route('pemilik.kost.edit', $revisi->id_kost) }}" class="font-bold underline shrink-0 ml-4">Perbaiki &amp; kirim ulang</a>
    </div>
@endforeach
@endsection
