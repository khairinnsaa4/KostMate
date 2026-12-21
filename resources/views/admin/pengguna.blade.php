@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Kelola Pengguna</strong>
@endsection

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Dashboard</a>
    <a href="{{ route('admin.pengguna') }}" class="block px-3.5 py-2.5 rounded-xl bg-white/15 text-white font-semibold">Kelola Pengguna</a>
    <a href="{{ route('admin.verifikasi') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Verifikasi Kost</a>
    <a href="{{ route('admin.kosts') }}" class="block px-3.5 py-2.5 rounded-xl text-cream-100 hover:bg-white/10 transition">Data Kost</a>
@endsection

@section('content')
<div class="mb-7">
    <h1 class="font-serif text-3xl font-bold text-stone-900">Kelola Pengguna</h1>
    <p class="text-sm text-stone-500 mt-1">Lihat dan kelola akun mahasiswa dan pemilik kost.</p>
</div>

<!-- Search & Filter Bar -->
<form action="{{ route('admin.pengguna') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex flex-wrap items-center gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
            class="w-64 px-4 py-2 rounded-xl border border-cream-200 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-earth-600">

        <select name="peran" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-cream-200 bg-white text-xs text-stone-700">
            <option value="">Semua peran</option>
            <option value="mahasiswa" {{ request('peran') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            <option value="pemilik" {{ request('peran') === 'pemilik' ? 'selected' : '' }}>Pemilik Kost</option>
            <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>

        <select name="status_akun" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-cream-200 bg-white text-xs text-stone-700">
            <option value="">Semua status</option>
            <option value="aktif" {{ request('status_akun') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ request('status_akun') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <span class="text-xs text-stone-400">{{ $penggunas->count() }} dari {{ $totalPengguna }} pengguna</span>
</form>

<div class="bg-white rounded-2xl border border-cream-200 overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-cream-100 text-stone-500 text-[11px] uppercase tracking-wider">
            <tr>
                <th class="px-6 py-3.5">NAMA</th>
                <th class="px-6 py-3.5">EMAIL</th>
                <th class="px-6 py-3.5">NOMOR HP</th>
                <th class="px-6 py-3.5">PERAN</th>
                <th class="px-6 py-3.5">STATUS AKUN</th>
                <th class="px-6 py-3.5 text-right">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-cream-100">
            @forelse($penggunas as $p)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cream-100 border border-cream-200 text-earth-700 flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(substr($p->nama, 0, 1)) }}
                            </div>
                            <strong class="text-stone-900">{{ $p->nama }}</strong>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-stone-600 text-xs">{{ $p->email }}</td>
                    <td class="px-6 py-4 text-stone-600 text-xs">{{ $p->no_hp }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold">
                            {{ $p->peran === 'pemilik' ? 'Pemilik Kost' : ucfirst($p->peran) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $p->status_akun === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                            &bull; {{ ucfirst($p->status_akun) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($p->id_pengguna !== auth()->id())
                            <form action="{{ route('admin.pengguna.toggle_status', $p->id_pengguna) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200 transition">
                                    Ubah Status
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-stone-400">Anda</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-stone-400 text-xs">Tidak ada pengguna yang sesuai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
