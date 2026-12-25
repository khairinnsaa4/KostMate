@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Kelola Pengguna</strong>
@endsection

@section('sidebar')
    @include('admin._sidebar')
@endsection

@section('content')
<div class="mb-7 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl font-bold text-stone-900">Kelola Pengguna</h1>
        <p class="text-sm text-stone-500 mt-1">Lihat dan kelola akun mahasiswa dan pemilik kost.</p>
    </div>
    <button type="button" onclick="openAddPemilikModal()"
        class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition shadow-sm">
        + Tambah Pemilik Kost
    </button>
</div>

<!-- Search & Filter Bar -->
<form action="{{ route('admin.pengguna') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <div class="flex flex-wrap items-center gap-3">
        <div class="relative">
            <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email..."
                class="w-72 pl-10 pr-9 py-2.5 rounded-xl border border-earth-600/60 bg-white text-xs text-stone-800 focus:outline-none focus:ring-2 focus:ring-earth-600/30 focus:border-earth-600">
            @if(request('q'))
                <a href="{{ route('admin.pengguna', array_filter(['peran' => request('peran'), 'status_akun' => request('status_akun')])) }}"
                   title="Hapus pencarian"
                   class="w-5 h-5 rounded-full bg-cream-100 text-stone-500 hover:bg-cream-200 flex items-center justify-center text-xs absolute right-2.5 top-1/2 -translate-y-1/2">&times;</a>
            @endif
        </div>

        <select name="peran" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-xs text-stone-700 focus:outline-none focus:border-earth-600">
            <option value="">Semua peran</option>
            <option value="mahasiswa" {{ request('peran') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            <option value="pemilik" {{ request('peran') === 'pemilik' ? 'selected' : '' }}>Pemilik Kost</option>
            <option value="admin" {{ request('peran') === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>

        <select name="status_akun" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-xs text-stone-700 focus:outline-none focus:border-earth-600">
            <option value="">Semua status</option>
            <option value="aktif" {{ request('status_akun') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ request('status_akun') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="flex items-center gap-4 text-xs">
        @if(request()->hasAny(['q', 'peran', 'status_akun']) && (request('q') || request('peran') || request('status_akun')))
            <a href="{{ route('admin.pengguna') }}" class="text-earth-700 font-semibold hover:underline">&times; Reset filter</a>
        @endif
        <span class="text-stone-500">{{ $penggunas->count() }} dari {{ $totalPengguna }} pengguna</span>
    </div>
</form>

@php
    $searchTerm = request('q');
    $highlight = function ($text) use ($searchTerm) {
        $escaped = e($text);
        if (!$searchTerm) return $escaped;
        $quoted = preg_quote(e($searchTerm), '/');
        return preg_replace('/(' . $quoted . ')/i', '<mark class="bg-amber-100 text-stone-900 rounded px-0.5">$1</mark>', $escaped);
    };
@endphp

<div class="bg-white rounded-2xl border border-cream-200 overflow-x-auto">
    <table class="min-w-[900px] w-full text-left text-sm">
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
                <tr class="hover:bg-cream-50/50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-cream-100 border border-cream-200 text-earth-700 flex items-center justify-center text-xs font-bold shrink-0">
                                {{ strtoupper(substr($p->nama, 0, 1)) }}
                            </div>
                            <strong class="text-stone-900">{!! $highlight($p->nama) !!}</strong>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-stone-600 text-xs">{!! $highlight($p->email) !!}</td>
                    <td class="px-6 py-4 text-stone-600 text-xs">{{ $p->no_hp }}</td>
                    <td class="px-6 py-4">
                        @php
                            $roleBadge = match($p->peran) {
                                'admin' => 'bg-purple-50 text-purple-700 border border-purple-200',
                                'pemilik' => 'bg-amber-50 text-amber-800 border border-amber-200',
                                default => 'bg-sky-50 text-sky-700 border border-sky-200',
                            };
                            $roleLabel = match($p->peran) {
                                'admin' => 'Admin',
                                'pemilik' => 'Pemilik Kost',
                                default => 'Mahasiswa',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $roleBadge }}">
                            {{ $roleLabel }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $p->status_akun === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500' }}">
                            &bull; {{ ucfirst($p->status_akun) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                        <button type="button"
                            onclick="openDetailModal({{ json_encode([
                                'id' => $p->id_pengguna,
                                'nama' => $p->nama,
                                'email' => $p->email,
                                'no_hp' => $p->no_hp,
                                'peran' => $p->peran === 'pemilik' ? 'Pemilik Kost' : ucfirst($p->peran),
                                'raw_peran' => $p->peran,
                                'status' => $p->status_akun,
                                'bookings_count' => $p->bookings_count ?? 0,
                                'kosts_count' => $p->kosts_count ?? 0,
                                'is_self' => $p->id_pengguna === auth()->id(),
                            ]) }})"
                            class="px-3.5 py-1.5 rounded-lg border border-cream-200 bg-white text-xs font-semibold text-stone-800 hover:bg-cream-100 transition">
                            Detail
                        </button>
                        @if($p->id_pengguna !== auth()->id())
                            <button type="button"
                                onclick="openStatusModal({{ $p->id_pengguna }}, '{{ addslashes($p->nama) }}', '{{ $p->email }}', '{{ $p->status_akun }}')"
                                class="px-3.5 py-1.5 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200 transition">
                                Ubah Status
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-20 text-center">
                        <div class="w-14 h-14 rounded-full bg-cream-100 text-earth-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-stone-900">Pengguna tidak ditemukan</h3>
                        <p class="text-xs text-stone-500 mt-1.5 mb-5">
                            Tidak ada hasil untuk {{ request('q') ? '“' . request('q') . '”' : 'filter ini' }}. Periksa ejaan atau ubah filter.
                        </p>
                        <a href="{{ route('admin.pengguna') }}" class="inline-block px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                            Reset pencarian
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Pemilik Kost -->
<div id="addPemilikModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-7 shadow-xl">
        <div class="flex items-center justify-between mb-1">
            <h3 class="font-serif text-xl font-bold text-stone-900">Daftarkan Pemilik Kost</h3>
            <button type="button" onclick="closeModals()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100 flex items-center justify-center">&times;</button>
        </div>
        <p class="text-xs text-stone-500 mb-5">Buat akun baru untuk pemilik kost agar langsung dapat login.</p>

        <form action="{{ route('admin.pengguna.store_pemilik') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nama lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Budi Santoso" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white focus:outline-none focus:ring-2 focus:ring-earth-600">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="pemilik@email.com" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white focus:outline-none focus:ring-2 focus:ring-earth-600">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="081234567890" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white focus:outline-none focus:ring-2 focus:ring-earth-600">
            </div>
            <div>
                <label class="block font-semibold text-stone-700 mb-1">Password awal</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white focus:outline-none focus:ring-2 focus:ring-earth-600">
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModals()" class="px-5 py-2.5 rounded-xl border border-cream-200 font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white font-semibold hover:bg-earth-700">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Drawer Detail Pengguna (O3-Detail-Pengguna) -->
<div id="detailModal" class="fixed inset-0 bg-black/40 z-50 hidden justify-end">
    <div class="bg-white w-full max-w-md h-full shadow-2xl flex flex-col">
        <div class="px-6 py-5 flex items-center justify-between border-b border-cream-200">
            <h3 class="font-serif text-xl font-bold text-stone-900">Detail Pengguna</h3>
            <button type="button" onclick="closeModals()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100 flex items-center justify-center">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-6 space-y-6 text-xs">
            <div class="flex items-center gap-4">
                <div id="det-initial" class="w-16 h-16 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center text-2xl font-bold shrink-0"></div>
                <div>
                    <strong id="det-nama" class="text-lg text-stone-900 block"></strong>
                    <div class="flex items-center gap-2 mt-1.5">
                        <span id="det-peran" class="px-2.5 py-1 rounded-lg bg-cream-100 text-earth-700 font-semibold"></span>
                        <span id="det-status-badge" class="px-2.5 py-1 rounded-full font-semibold"></span>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-earth-600 mb-2">INFORMASI AKUN</div>
                <div class="divide-y divide-cream-100 border-t border-cream-100">
                    <div class="py-3 flex justify-between items-center">
                        <span class="text-stone-500">Nama lengkap</span>
                        <strong id="det-nama2" class="text-stone-900"></strong>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <span class="text-stone-500">Email</span>
                        <strong id="det-email" class="text-stone-900"></strong>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <span class="text-stone-500">Nomor HP</span>
                        <strong id="det-hp" class="text-stone-900"></strong>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <span class="text-stone-500">Peran</span>
                        <span id="det-peran2" class="px-2.5 py-0.5 rounded-lg bg-cream-100 text-earth-700 font-semibold"></span>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <span class="text-stone-500">Status akun</span>
                        <span id="det-status-badge2" class="px-2.5 py-0.5 rounded-full font-semibold"></span>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-earth-600 mb-2">AKTIVITAS</div>
                <div class="divide-y divide-cream-100 border-t border-cream-100">
                    <div class="py-3 flex justify-between items-center">
                        <span id="det-act-label1" class="text-stone-500">Total booking</span>
                        <strong id="det-bookings" class="text-stone-900"></strong>
                    </div>
                    <div class="py-3 flex justify-between items-center">
                        <span id="det-act-label2" class="text-stone-500">Total kost</span>
                        <strong id="det-kosts" class="text-stone-900"></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-cream-200 flex gap-3 bg-white">
            <button type="button" onclick="closeModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50">Tutup</button>
            <button type="button" id="det-ubah-btn" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Ubah Status</button>
        </div>
    </div>
</div>

<!-- Modal Ubah Status Akun (O4-Ubah-Status) -->
<div id="statusModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-7 shadow-xl">
        <h3 class="font-serif text-xl font-bold text-stone-900">Ubah Status Akun</h3>
        <p class="text-xs text-stone-500 mt-1 mb-5">Pilih status baru untuk akun ini.</p>

        <div class="p-3.5 rounded-xl bg-cream-50 border border-cream-200 flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
                <div id="st-initial" class="w-9 h-9 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center text-xs font-bold"></div>
                <div>
                    <strong id="st-nama" class="text-xs text-stone-900 block"></strong>
                    <span id="st-email" class="text-[11px] text-stone-500"></span>
                </div>
            </div>
            <span id="st-current" class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold"></span>
        </div>

        <div class="text-xs font-bold text-stone-800 mb-2.5">Status baru</div>
        <div class="space-y-2.5 mb-4 text-xs">
            <label id="opt-aktif" class="flex items-start gap-3 p-3.5 rounded-xl border border-cream-200 cursor-pointer transition">
                <input type="radio" name="new_status" value="aktif" onchange="updateStatusRadioStyle()" class="mt-0.5 accent-earth-700">
                <div>
                    <strong class="block text-stone-900">Aktif</strong>
                    <span class="text-stone-500">Pengguna dapat login dan memakai KostMate.</span>
                </div>
            </label>
            <label id="opt-nonaktif" class="flex items-start gap-3 p-3.5 rounded-xl border border-cream-200 cursor-pointer transition">
                <input type="radio" name="new_status" value="nonaktif" onchange="updateStatusRadioStyle()" class="mt-0.5 accent-earth-700">
                <div>
                    <strong class="block text-stone-900">Nonaktif</strong>
                    <span class="text-stone-500">Pengguna tidak dapat login sampai diaktifkan kembali.</span>
                </div>
            </label>
        </div>

        <p class="text-[11px] text-stone-400 mb-5">Perubahan akan meminta konfirmasi pada langkah berikutnya.</p>

        <div class="flex justify-end gap-2.5">
            <button type="button" onclick="closeModals()" class="px-5 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">Batal</button>
            <button type="button" onclick="submitStatusChange()" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Simpan Perubahan</button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Nonaktifkan (O5-Konfirmasi-Nonaktifkan) -->
<div id="confirmModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-8 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-700 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
            </svg>
        </div>
        <h3 id="conf-title" class="font-serif text-xl font-bold text-stone-900">Nonaktifkan akun?</h3>
        <p id="conf-desc" class="text-xs text-stone-500 mt-2 mb-6 leading-relaxed">Pengguna tidak akan dapat login sampai akunnya diaktifkan kembali. Data booking tetap tersimpan.</p>

        <form id="statusForm" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-800 hover:bg-cream-50">Kembali</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Ya, Nonaktifkan</button>
        </form>
    </div>
</div>

<script>
    let currentUserId = null;
    let currentUserNama = '';

    function closeModals() {
        ['detailModal', 'statusModal', 'confirmModal', 'addPemilikModal'].forEach(id => {
            const el = document.getElementById(id);
            el.classList.add('hidden');
            el.classList.remove('flex');
        });
    }

    function openAddPemilikModal() {
        closeModals();
        const modal = document.getElementById('addPemilikModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openDetailModal(user) {
        closeModals();
        document.getElementById('det-initial').textContent = user.nama.charAt(0).toUpperCase();
        document.getElementById('det-nama').textContent = user.nama;
        document.getElementById('det-nama2').textContent = user.nama;
        document.getElementById('det-email').textContent = user.email;
        document.getElementById('det-hp').textContent = user.no_hp;
        document.getElementById('det-peran').textContent = user.peran;
        document.getElementById('det-peran2').textContent = user.peran;
        document.getElementById('det-bookings').textContent = user.bookings_count;
        document.getElementById('det-kosts').textContent = user.kosts_count;

        const statusText = '• ' + (user.status === 'aktif' ? 'Aktif' : 'Nonaktif');
        const statusCls = 'px-2.5 py-0.5 rounded-full font-semibold ' + (user.status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500');
        ['det-status-badge', 'det-status-badge2'].forEach(id => {
            const b = document.getElementById(id);
            b.textContent = statusText;
            b.className = statusCls;
        });

        const btn = document.getElementById('det-ubah-btn');
        btn.style.display = user.is_self ? 'none' : 'block';
        btn.onclick = () => openStatusModal(user.id, user.nama, user.email, user.status);

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function updateStatusRadioStyle() {
        const selected = document.querySelector('input[name="new_status"]:checked')?.value;
        const aktifLabel = document.getElementById('opt-aktif');
        const nonaktifLabel = document.getElementById('opt-nonaktif');
        aktifLabel.className = 'flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition ' +
            (selected === 'aktif' ? 'border-earth-600 bg-cream-50' : 'border-cream-200 bg-white');
        nonaktifLabel.className = 'flex items-start gap-3 p-3.5 rounded-xl border cursor-pointer transition ' +
            (selected === 'nonaktif' ? 'border-earth-600 bg-cream-50' : 'border-cream-200 bg-white');
    }

    function openStatusModal(id, nama, email, status) {
        closeModals();
        currentUserId = id;
        currentUserNama = nama;
        document.getElementById('st-initial').textContent = nama.charAt(0).toUpperCase();
        document.getElementById('st-nama').textContent = nama;
        document.getElementById('st-email').textContent = email;
        const st = document.getElementById('st-current');
        st.textContent = '• ' + (status === 'aktif' ? 'Aktif' : 'Nonaktif');
        st.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-semibold ' + (status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500');

        document.querySelectorAll('input[name="new_status"]').forEach(r => r.checked = (r.value === status));
        updateStatusRadioStyle();

        const modal = document.getElementById('statusModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function submitStatusChange() {
        const selected = document.querySelector('input[name="new_status"]:checked')?.value;
        const form = document.getElementById('statusForm');
        form.action = '/admin/pengguna/' + currentUserId + '/toggle-status';

        if (selected === 'nonaktif') {
            closeModals();
            document.getElementById('conf-title').textContent = 'Nonaktifkan akun ' + currentUserNama + '?';
            document.getElementById('conf-desc').textContent = currentUserNama + ' tidak akan dapat login sampai akunnya diaktifkan kembali. Data booking tetap tersimpan.';
            const modal = document.getElementById('confirmModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        } else {
            form.submit();
        }
    }
</script>
@endsection
