@extends('layouts.dashboard')

@section('title', 'Profil Pemilik — KostMate')
@section('breadcrumb')
    Pemilik Kost / <strong class="text-stone-800">Profil</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
@php
    $initials = collect(explode(' ', trim($user->nama)))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
@endphp

<div class="flex flex-wrap items-center justify-between gap-4 mb-7">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Profil</h1>
        <p class="text-sm text-stone-500 mt-1">Kelola data akun dan keamananmu.</p>
    </div>
    <button type="button" onclick="openEditProfilModal()"
        class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition flex items-center gap-2">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487z"/>
        </svg>
        <span>Edit Profil</span>
    </button>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    <!-- Left Summary Card -->
    <div class="bg-white rounded-2xl border border-cream-200 p-7 text-center">
        <div class="w-20 h-20 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center text-2xl font-bold mx-auto mb-4 overflow-hidden">
            @if($user->foto_profil)
                <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->nama }}" class="w-full h-full object-cover">
            @else
                {{ $initials ?: 'P' }}
            @endif
        </div>
        <h2 class="font-serif text-xl font-bold text-stone-900">{{ $user->nama }}</h2>
        <p class="text-xs text-stone-500 mt-0.5">Pemilik Kost</p>
        <span class="inline-block mt-3 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
            &bull; Akun aktif
        </span>

        <div class="border-t border-cream-100 mt-6 pt-5 grid grid-cols-3 gap-2">
            <div>
                <div class="text-lg font-bold text-stone-900">{{ $totalKost ?? 0 }}</div>
                <div class="text-[11px] text-stone-400">Kost</div>
            </div>
            <div>
                <div class="text-lg font-bold text-stone-900">{{ $totalKamar ?? 0 }}</div>
                <div class="text-[11px] text-stone-400">Kamar</div>
            </div>
            <div>
                <div class="text-lg font-bold text-stone-900">{{ $totalBooking ?? 0 }}</div>
                <div class="text-[11px] text-stone-400">Booking</div>
            </div>
        </div>
    </div>

    <!-- Right Stacked Cards -->
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-serif text-base font-bold text-stone-900">Data Diri</h3>
                <button type="button" onclick="openEditProfilModal()" class="text-xs font-semibold text-earth-700 hover:underline">Ubah</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8 text-xs">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">NAMA LENGKAP</div>
                    <div class="text-sm text-stone-900">{{ $user->nama }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">EMAIL</div>
                    <div class="text-sm text-stone-900">{{ $user->email }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">NOMOR HP / WHATSAPP</div>
                    <div class="text-sm text-stone-900">{{ $user->no_hp }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-stone-400 mb-1">BERGABUNG SEJAK</div>
                    <div class="text-sm text-stone-900">{{ $user->created_at ? $user->created_at->format('F Y') : '-' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h3 class="font-serif text-base font-bold text-stone-900 mb-4">Keamanan</h3>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <strong class="text-sm text-stone-900 block">Password</strong>
                    <span class="text-xs text-stone-400">Gunakan password yang kuat untuk melindungi akunmu</span>
                </div>
                <button type="button" onclick="openPasswordModal()"
                    class="px-4 py-2 rounded-xl border border-cream-200 bg-white text-xs font-semibold text-stone-800 hover:bg-cream-50 transition whitespace-nowrap">
                    Ubah Password
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6 flex items-center justify-between gap-4">
            <div>
                <strong class="text-sm text-stone-900 block">Keluar dari akun</strong>
                <span class="text-xs text-stone-400">Kamu perlu masuk lagi untuk mengelola kost</span>
            </div>
            <button type="button" onclick="openKeluarModal()" class="px-4 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100 transition">
                Keluar
            </button>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->
<div id="editProfilModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-cream-200 mb-5">
            <h3 class="font-serif text-xl font-bold text-stone-900">Edit Profil</h3>
            <button type="button" onclick="closeEditProfilModal()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100">&times;</button>
        </div>

        <form action="{{ route('pemilik.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="flex items-center gap-4 pb-2">
                <div class="w-16 h-16 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center text-xl font-bold shrink-0 overflow-hidden">
                    @if($user->foto_profil)
                        <img id="pemilikFotoImg" src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->nama }}" class="w-full h-full object-cover">
                    @else
                        <span id="pemilikFotoInitials">{{ $initials ?: 'P' }}</span>
                        <img id="pemilikFotoImg" src="" alt="{{ $user->nama }}" class="w-full h-full object-cover hidden">
                    @endif
                </div>
                <div>
                    <input type="file" id="pemilikFotoInput" name="foto_profil" accept="image/jpeg,image/png" class="hidden" onchange="previewPemilikFoto(this)">
                    <button type="button" onclick="document.getElementById('pemilikFotoInput').click()"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-cream-200 bg-white text-xs font-semibold text-stone-800 hover:bg-cream-50 transition">
                        Ganti Foto
                    </button>
                    <p class="text-[11px] text-stone-400 mt-1.5">JPG atau PNG, maks. 2 MB</p>
                </div>
            </div>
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
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeEditProfilModal()" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Password -->
<div id="ubahPasswordModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-cream-200 mb-4">
            <div>
                <h3 class="font-serif text-xl font-bold text-stone-900">Ubah password</h3>
                <p class="text-xs text-stone-500 mt-0.5">Gunakan minimal 8 karakter dengan kombinasi huruf dan angka.</p>
            </div>
            <button type="button" onclick="closePasswordModal()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100">&times;</button>
        </div>
        <form action="{{ route('pemilik.profil.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Password lama</label>
                <input type="password" name="current_password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Password baru</label>
                <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Konfirmasi password baru</label>
                <input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru" class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closePasswordModal()" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Keluar dari Akun -->
<div id="keluarModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-7 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
            </svg>
        </div>
        <h3 class="font-serif text-lg font-bold text-stone-900">Keluar dari akun?</h3>
        <p class="text-xs text-stone-500 mt-2 mb-6">Kamu perlu masuk lagi untuk mengelola kost.</p>
        <form action="{{ route('logout') }}" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeKeluarModal()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Ya, Keluar</button>
        </form>
    </div>
</div>

<script>
    function openEditProfilModal() {
        const m = document.getElementById('editProfilModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeEditProfilModal() {
        const m = document.getElementById('editProfilModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openPasswordModal() {
        const m = document.getElementById('ubahPasswordModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closePasswordModal() {
        const m = document.getElementById('ubahPasswordModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function openKeluarModal() {
        const m = document.getElementById('keluarModal');
        m.classList.remove('hidden');
        m.classList.add('flex');
    }
    function closeKeluarModal() {
        const m = document.getElementById('keluarModal');
        m.classList.add('hidden');
        m.classList.remove('flex');
    }
    function previewPemilikFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.getElementById('pemilikFotoImg');
                const initials = document.getElementById('pemilikFotoInitials');
                img.src = e.target.result;
                img.classList.remove('hidden');
                if (initials) initials.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
