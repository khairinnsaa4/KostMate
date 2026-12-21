@extends('layouts.dashboard')

@section('title', 'Profil Pemilik — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Profil</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="mb-7">
        <h1 class="font-serif text-3xl font-bold text-stone-900">Profil Akun</h1>
        <p class="text-sm text-stone-500 mt-1">Kelola informasi akun pemilik kost.</p>
    </div>

    <div class="bg-white rounded-2xl border border-cream-200 p-6">
        <form action="{{ route('pemilik.profil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-cream-50 text-stone-500 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
