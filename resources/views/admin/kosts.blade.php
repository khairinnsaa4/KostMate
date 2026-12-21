@extends('layouts.dashboard')

@section('title', 'Kelola Data Kost — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Data Kost</strong>
@endsection

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Dashboard</a>
    <a href="{{ route('admin.pengguna') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Kelola Pengguna</a>
    <a href="{{ route('admin.verifikasi') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Verifikasi Kost</a>
    <a href="{{ route('admin.kosts') }}" class="block px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold">Data Kost</a>
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Kelola Data Kost</h1>
    <p class="text-sm text-stone-500 mt-1">Status verifikasi dan status tayang dikelola terpisah.</p>
</div>

<div class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3.5">NAMA KOST</th>
                <th class="px-6 py-3.5">PEMILIK</th>
                <th class="px-6 py-3.5">KECAMATAN</th>
                <th class="px-6 py-3.5">STATUS VERIFIKASI</th>
                <th class="px-6 py-3.5">STATUS TAYANG</th>
                <th class="px-6 py-3.5 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @foreach($kosts as $kost)
                <tr>
                    <td class="px-6 py-4 font-bold text-stone-900">{{ $kost->nama_kost }}</td>
                    <td class="px-6 py-4 text-stone-600">{{ $kost->pemilik->nama ?? '-' }}</td>
                    <td class="px-6 py-4 text-stone-600">{{ $kost->kecamatan }}</td>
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
                        <form action="{{ route('admin.kost.toggle_tayang', $kost->id_kost) }}" method="POST" class="inline-flex items-center gap-2">
                            @csrf
                            <button type="submit" class="w-10 h-5 rounded-full transition relative {{ $kost->status_tayang === 'Tayang' ? 'bg-earth-600' : 'bg-stone-200' }}">
                                <span class="block w-4 h-4 rounded-full bg-white shadow transform transition {{ $kost->status_tayang === 'Tayang' ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                            </button>
                            <span class="text-xs text-stone-600">{{ $kost->status_tayang === 'Tayang' ? 'Tayang' : 'Tidak tayang' }}</span>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('kost.show', $kost->id_kost) }}" target="_blank"
                           class="inline-block px-3.5 py-1.5 rounded-lg border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<p class="text-xs text-stone-400 mt-3">Kost hanya dapat ditayangkan setelah berstatus Terverifikasi.</p>
@endsection
