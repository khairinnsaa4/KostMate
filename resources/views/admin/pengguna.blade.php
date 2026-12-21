@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna — KostMate')
@section('breadcrumb')
    Admin / <strong class="text-stone-800">Kelola Pengguna</strong>
@endsection

@section('sidebar')
    @include('admin._sidebar')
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

    <div class="flex items-center gap-3 text-xs">
        @if(request()->hasAny(['q', 'peran', 'status_akun']))
            <a href="{{ route('admin.pengguna') }}" class="text-earth-700 font-semibold hover:underline">&times; Reset filter</a>
        @endif
        <span class="text-stone-400">{{ $penggunas->count() }} dari {{ $totalPengguna }} pengguna</span>
    </div>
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
                    <td class="px-6 py-4 text-right space-x-2">
                        <button type="button"
                            onclick="openDetailModal({{ json_encode([
                                'id' => $p->id_pengguna,
                                'nama' => $p->nama,
                                'email' => $p->email,
                                'no_hp' => $p->no_hp,
                                'peran' => $p->peran === 'pemilik' ? 'Pemilik Kost' : ucfirst($p->peran),
                                'status' => $p->status_akun,
                                'bookings_count' => $p->bookings_count ?? 0,
                                'kosts_count' => $p->kosts_count ?? 0,
                                'is_self' => $p->id_pengguna === auth()->id(),
                            ]) }})"
                            class="px-3 py-1.5 rounded-lg border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100 transition">
                            Detail
                        </button>
                        @if($p->id_pengguna !== auth()->id())
                            <button type="button"
                                onclick="openStatusModal({{ $p->id_pengguna }}, '{{ addslashes($p->nama) }}', '{{ $p->email }}', '{{ $p->status_akun }}')"
                                class="px-3 py-1.5 rounded-lg bg-cream-100 text-earth-700 text-xs font-semibold hover:bg-cream-200 transition">
                                Ubah Status
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="w-12 h-12 rounded-full bg-cream-100 text-earth-600 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-stone-900">Pengguna tidak ditemukan</h3>
                        <p class="text-xs text-stone-500 mt-1 mb-4">
                            Tidak ada hasil untuk {{ request('q') ? '“' . request('q') . '”' : 'filter ini' }}. Periksa ejaan atau ubah filter.
                        </p>
                        <a href="{{ route('admin.pengguna') }}" class="inline-block px-5 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">
                            Reset pencarian
                        </a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Detail Pengguna (O3-Detail-Pengguna) -->
<div id="detailModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-4 border-b border-cream-200">
            <h3 class="font-serif text-xl font-bold text-stone-900">Detail Pengguna</h3>
            <button type="button" onclick="closeModals()" class="w-8 h-8 rounded-full border border-cream-200 text-stone-500 hover:bg-cream-100">&times;</button>
        </div>

        <div class="py-5 space-y-5 text-xs">
            <div class="flex items-center gap-3">
                <div id="det-initial" class="w-12 h-12 rounded-full bg-cream-100 text-earth-700 flex items-center justify-center text-lg font-bold"></div>
                <div>
                    <strong id="det-nama" class="text-base text-stone-900 block"></strong>
                    <div class="flex gap-1.5 mt-1">
                        <span id="det-peran" class="px-2 py-0.5 rounded bg-cream-100 text-earth-700 font-semibold"></span>
                        <span id="det-status-badge" class="px-2 py-0.5 rounded-full font-semibold"></span>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-earth-600 mb-2">INFORMASI AKUN</div>
                <div class="divide-y divide-cream-100">
                    <div class="py-2 flex justify-between"><span class="text-stone-400">Nama lengkap</span><strong id="det-nama2" class="text-stone-800"></strong></div>
                    <div class="py-2 flex justify-between"><span class="text-stone-400">Email</span><strong id="det-email" class="text-stone-800"></strong></div>
                    <div class="py-2 flex justify-between"><span class="text-stone-400">Nomor HP</span><strong id="det-hp" class="text-stone-800"></strong></div>
                </div>
            </div>

            <div>
                <div class="text-[10px] font-bold uppercase tracking-wider text-earth-600 mb-2">AKTIVITAS</div>
                <div class="divide-y divide-cream-100">
                    <div class="py-2 flex justify-between"><span class="text-stone-400">Total booking</span><strong id="det-bookings" class="text-stone-800"></strong></div>
                    <div class="py-2 flex justify-between"><span class="text-stone-400">Total kost</span><strong id="det-kosts" class="text-stone-800"></strong></div>
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="button" onclick="closeModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700">Tutup</button>
            <button type="button" id="det-ubah-btn" class="flex-1 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Ubah Status</button>
        </div>
    </div>
</div>

<!-- Modal Ubah Status Akun (O4-Ubah-Status) -->
<div id="statusModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <h3 class="font-serif text-xl font-bold text-stone-900">Ubah Status Akun</h3>
        <p class="text-xs text-stone-500 mt-1 mb-4">Pilih status baru untuk akun ini.</p>

        <div class="p-3 rounded-xl bg-cream-50 border border-cream-200 flex items-center justify-between mb-4">
            <div>
                <strong id="st-nama" class="text-xs text-stone-900 block"></strong>
                <span id="st-email" class="text-[11px] text-stone-500"></span>
            </div>
            <span id="st-current" class="px-2 py-0.5 rounded-full text-[11px] font-semibold"></span>
        </div>

        <div class="space-y-2.5 mb-5 text-xs">
            <label class="flex items-start gap-3 p-3 rounded-xl border border-cream-200 cursor-pointer">
                <input type="radio" name="new_status" value="aktif" class="mt-0.5">
                <div><strong class="block text-stone-900">Aktif</strong><span class="text-stone-500">Pengguna dapat login dan memakai KostMate.</span></div>
            </label>
            <label class="flex items-start gap-3 p-3 rounded-xl border border-cream-200 cursor-pointer">
                <input type="radio" name="new_status" value="nonaktif" class="mt-0.5">
                <div><strong class="block text-stone-900">Nonaktif</strong><span class="text-stone-500">Pengguna tidak dapat login sampai diaktifkan kembali.</span></div>
            </label>
        </div>

        <div class="flex justify-end gap-2">
            <button type="button" onclick="closeModals()" class="px-4 py-2 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700">Batal</button>
            <button type="button" onclick="submitStatusChange()" class="px-4 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700">Simpan Perubahan</button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Nonaktifkan (O5-Konfirmasi-Nonaktifkan) -->
<div id="confirmModal" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl text-center">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 text-lg font-bold">!</div>
        <h3 id="conf-title" class="font-serif text-lg font-bold text-stone-900">Nonaktifkan akun?</h3>
        <p class="text-xs text-stone-500 mt-1 mb-5">Pengguna tidak akan dapat login sampai akunnya diaktifkan kembali.</p>

        <form id="statusForm" method="POST" class="flex gap-3">
            @csrf
            <button type="button" onclick="closeModals()" class="flex-1 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700">Kembali</button>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700">Ya, Nonaktifkan</button>
        </form>
    </div>
</div>

<script>
    let currentUserId = null;
    let currentUserNama = '';

    function closeModals() {
        ['detailModal', 'statusModal', 'confirmModal'].forEach(id => {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        });
    }

    function openDetailModal(user) {
        closeModals();
        document.getElementById('det-initial').textContent = user.nama.charAt(0).toUpperCase();
        document.getElementById('det-nama').textContent = user.nama;
        document.getElementById('det-nama2').textContent = user.nama;
        document.getElementById('det-email').textContent = user.email;
        document.getElementById('det-hp').textContent = user.no_hp;
        document.getElementById('det-peran').textContent = user.peran;
        document.getElementById('det-bookings').textContent = user.bookings_count;
        document.getElementById('det-kosts').textContent = user.kosts_count;

        const badge = document.getElementById('det-status-badge');
        badge.textContent = '• ' + (user.status === 'aktif' ? 'Aktif' : 'Nonaktif');
        badge.className = 'px-2 py-0.5 rounded-full font-semibold ' + (user.status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500');

        const btn = document.getElementById('det-ubah-btn');
        btn.style.display = user.is_self ? 'none' : 'block';
        btn.onclick = () => openStatusModal(user.id, user.nama, user.email, user.status);

        document.getElementById('detailModal').classList.remove('hidden');
        document.getElementById('detailModal').classList.add('flex');
    }

    function openStatusModal(id, nama, email, status) {
        closeModals();
        currentUserId = id;
        currentUserNama = nama;
        document.getElementById('st-nama').textContent = nama;
        document.getElementById('st-email').textContent = email;
        const st = document.getElementById('st-current');
        st.textContent = '• ' + (status === 'aktif' ? 'Aktif' : 'Nonaktif');
        st.className = 'px-2 py-0.5 rounded-full text-[11px] font-semibold ' + (status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-500');

        document.querySelectorAll('input[name="new_status"]').forEach(r => r.checked = (r.value === status));
        document.getElementById('statusModal').classList.remove('hidden');
        document.getElementById('statusModal').classList.add('flex');
    }

    function submitStatusChange() {
        const selected = document.querySelector('input[name="new_status"]:checked')?.value;
        const form = document.getElementById('statusForm');
        form.action = '/admin/pengguna/' + currentUserId + '/toggle-status';

        if (selected === 'nonaktif') {
            closeModals();
            document.getElementById('conf-title').textContent = 'Nonaktifkan akun ' + currentUserNama + '?';
            document.getElementById('confirmModal').classList.remove('hidden');
            document.getElementById('confirmModal').classList.add('flex');
        } else {
            form.submit();
        }
    }
</script>
@endsection
