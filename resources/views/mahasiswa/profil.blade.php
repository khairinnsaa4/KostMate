@extends('layouts.dashboard')

@section('title', 'Profil Saya — KostMate')
@section('breadcrumb')
    Mahasiswa / <strong class="text-stone-800">Profil</strong>
@endsection

@section('sidebar')
    @include('mahasiswa._sidebar')
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="font-serif text-3xl font-bold text-stone-900">Profil Akun</h1>
            <p class="text-sm text-stone-500 mt-1">Kelola informasi akun Anda di KostMate.</p>
        </div>
        <a href="{{ route('mahasiswa.bookings') }}" class="px-4 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
            Lihat Riwayat Booking
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-cream-200 p-6">
        <div class="flex items-center gap-4 pb-6 mb-6 border-b border-cream-100">
            <div class="w-14 h-14 rounded-full bg-cream-100 border border-cream-200 text-earth-700 flex items-center justify-center text-xl font-bold">
                {{ strtoupper(substr($user->nama, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-stone-900">{{ $user->nama }}</h2>
                <p class="text-xs text-stone-500">{{ $user->email }} &bull; {{ ucfirst($user->peran) }}</p>
            </div>
        </div>

        <form action="{{ route('mahasiswa.profil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-cream-50 text-stone-500 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
