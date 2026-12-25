@extends('layouts.dashboard')

@section('title', 'Data Kost — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Data Kost</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-7">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Data Kost</h1>
        <p class="text-sm text-stone-500 mt-1">Kelola kost milikmu dan ajukan verifikasi.</p>
    </div>
    <a href="{{ route('pemilik.kost.create') }}" class="px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
        + Tambah Kost
    </a>
</div>

<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
    <table class="min-w-[900px] w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3.5">NAMA KOST</th>
                <th class="px-6 py-3.5">KECAMATAN</th>
                <th class="px-6 py-3.5">TIPE</th>
                <th class="px-6 py-3.5">STATUS VERIFIKASI</th>
                <th class="px-6 py-3.5">STATUS TAYANG</th>
                <th class="px-6 py-3.5 text-right">AKSI</th>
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
                        <a href="{{ route('pemilik.kost.show', $kost->id_kost) }}" class="px-3 py-1.5 rounded-lg border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100">Detail</a>
                        <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}" class="px-3 py-1.5 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-stone-400 text-xs">Belum ada kost.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<p class="text-xs text-stone-400 mt-3">Status tayang hanya dapat aktif setelah kost terverifikasi oleh admin.</p>
@endsection
