@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Dashboard</strong>
@endsection

@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Dashboard Admin</h1>
    <p class="text-sm text-stone-500 mt-1">Pantau pengguna dan antrean verifikasi kost.</p>
</div>

<!-- Row 1: 4 Clickable Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
    <a href="{{ route('admin.pengguna') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['total_pengguna'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Total pengguna &rarr;</div>
    </a>
    <a href="{{ route('admin.pengguna', ['peran' => 'mahasiswa']) }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['mahasiswa'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Mahasiswa &rarr;</div>
    </a>
    <a href="{{ route('admin.pengguna', ['peran' => 'pemilik']) }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['pemilik'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Pemilik kost &rarr;</div>
    </a>
    <a href="{{ route('admin.kosts') }}" class="block bg-white rounded-2xl border border-cream-200 p-5 hover:border-earth-600 hover:shadow-sm transition">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['total_kost'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Total kost &rarr;</div>
    </a>
</div>

<!-- Row 2: 3 Clickable Filter Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <a href="{{ route('admin.dashboard', ['status' => 'Menunggu Verifikasi']) }}"
       class="block rounded-2xl p-5 transition {{ $activeStatus === 'Menunggu Verifikasi' ? 'bg-earth-700 text-white shadow-sm' : 'bg-white border border-cream-200 text-stone-900 hover:border-earth-600' }}">
        <div class="text-3xl font-bold">{{ $stats['menunggu_verifikasi'] }}</div>
        <div class="text-xs mt-1 {{ $activeStatus === 'Menunggu Verifikasi' ? 'text-cream-200' : 'text-stone-500' }}">Menunggu verifikasi &rarr;</div>
    </a>
    <a href="{{ route('admin.dashboard', ['status' => 'Terverifikasi']) }}"
       class="block rounded-2xl p-5 transition {{ $activeStatus === 'Terverifikasi' ? 'bg-earth-700 text-white shadow-sm' : 'bg-white border border-cream-200 text-stone-900 hover:border-earth-600' }}">
        <div class="text-3xl font-bold">{{ $stats['terverifikasi'] }}</div>
        <div class="text-xs mt-1 {{ $activeStatus === 'Terverifikasi' ? 'text-cream-200' : 'text-stone-500' }}">Terverifikasi &rarr;</div>
    </a>
    <a href="{{ route('admin.dashboard', ['status' => 'Perlu Perbaikan']) }}"
       class="block rounded-2xl p-5 transition {{ $activeStatus === 'Perlu Perbaikan' ? 'bg-earth-700 text-white shadow-sm' : 'bg-white border border-cream-200 text-stone-900 hover:border-earth-600' }}">
        <div class="text-3xl font-bold">{{ $stats['perlu_perbaikan'] }}</div>
        <div class="text-xs mt-1 {{ $activeStatus === 'Perlu Perbaikan' ? 'text-cream-200' : 'text-stone-500' }}">Perlu perbaikan &rarr;</div>
    </a>
</div>

<!-- Filtered Kost Table -->
<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
    <div class="px-6 py-4 flex items-center justify-between border-b border-cream-200">
        <div class="flex items-center gap-3">
            <h2 class="font-serif text-lg font-bold text-stone-900">
                @if($activeStatus === 'Menunggu Verifikasi')
                    Antrean Verifikasi Terbaru
                @elseif($activeStatus === 'Terverifikasi')
                    Kost Terverifikasi
                @else
                    Kost Perlu Perbaikan
                @endif
            </h2>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $activeStatus === 'Terverifikasi' ? 'bg-emerald-50 text-emerald-700' : ($activeStatus === 'Perlu Perbaikan' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">
                {{ $antreanVerifikasi->count() }} kost
            </span>
        </div>
        @if($activeStatus === 'Menunggu Verifikasi')
            <a href="{{ route('admin.verifikasi') }}" class="text-xs font-semibold text-earth-700 hover:underline">Lihat semua</a>
        @else
            <a href="{{ route('admin.kosts', ['status' => $activeStatus]) }}" class="text-xs font-semibold text-earth-700 hover:underline">Lihat semua</a>
        @endif
    </div>

    <table class="min-w-[700px] w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3">KOST / PEMILIK</th>
                <th class="px-6 py-3">KECAMATAN</th>
                <th class="px-6 py-3">DIAJUKAN</th>
                <th class="px-6 py-3 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @forelse($antreanVerifikasi as $kost)
                <tr>
                    <td class="px-6 py-4">
                        <strong class="text-stone-900 block">{{ $kost->nama_kost }}</strong>
                        <span class="text-xs text-stone-400">{{ $kost->pemilik->nama ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-stone-600">{{ $kost->kecamatan }}</td>
                    <td class="px-6 py-4 text-stone-500 text-xs">{{ $kost->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        @if($activeStatus === 'Menunggu Verifikasi')
                            <a href="{{ route('admin.verifikasi', ['kost' => $kost->id_kost]) }}"
                               class="inline-block px-4 py-1.5 rounded-lg bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                                Periksa
                            </a>
                        @else
                            <a href="{{ route('admin.kost.detail', $kost->id_kost) }}"
                               class="inline-block px-4 py-1.5 rounded-lg border border-cream-200 text-stone-700 text-xs font-semibold hover:bg-cream-100 transition">
                                Detail
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-stone-400 text-xs">
                        Tidak ada kost dengan status {{ strtolower($activeStatus) }}.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
