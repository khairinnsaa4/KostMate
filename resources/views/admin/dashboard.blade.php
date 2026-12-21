@extends('layouts.dashboard')

@section('title', 'Dashboard Admin — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Dashboard</strong>
@endsection

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold">Dashboard</a>
    <a href="{{ route('admin.pengguna') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Kelola Pengguna</a>
    <a href="{{ route('admin.verifikasi') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Verifikasi Kost</a>
    <a href="{{ route('admin.kosts') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Data Kost</a>
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Dashboard Admin</h1>
    <p class="text-sm text-stone-500 mt-1">Pantau pengguna dan antrean verifikasi kost.</p>
</div>

<!-- Row 1: 4 Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-5">
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['total_pengguna'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Total pengguna</div>
    </div>
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['mahasiswa'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Mahasiswa</div>
    </div>
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['pemilik'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Pemilik kost</div>
    </div>
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['total_kost'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Total kost</div>
    </div>
</div>

<!-- Row 2: 3 Stat Cards (First one solid brown!) -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-earth-700 text-white rounded-2xl p-5">
        <div class="text-3xl font-bold">{{ $stats['menunggu_verifikasi'] }}</div>
        <div class="text-xs text-cream-200 mt-1">Menunggu verifikasi</div>
    </div>
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['terverifikasi'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Terverifikasi</div>
    </div>
    <div class="bg-white rounded-2xl border border-cream-200 p-5">
        <div class="text-3xl font-bold text-stone-900">{{ $stats['perlu_perbaikan'] }}</div>
        <div class="text-xs text-stone-500 mt-1">Perlu perbaikan</div>
    </div>
</div>

<!-- Antrean Verifikasi Terbaru -->
<div class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
    <div class="px-6 py-4 flex items-center justify-between border-b border-cream-200">
        <h2 class="font-serif text-lg font-bold text-stone-900">Antrean Verifikasi Terbaru</h2>
        <a href="{{ route('admin.verifikasi') }}" class="text-xs font-semibold text-earth-700 hover:underline">Lihat semua</a>
    </div>

    <table class="w-full text-left text-sm">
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
                        <a href="{{ route('admin.verifikasi', ['kost' => $kost->id_kost]) }}"
                           class="inline-block px-4 py-1.5 rounded-lg bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                            Periksa
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-stone-400 text-xs">Tidak ada kost yang menunggu verifikasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
