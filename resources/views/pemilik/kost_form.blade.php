@extends('layouts.dashboard')

@section('title', ($kost ? 'Edit Data Kost' : 'Tambah Kost') . ' — KostMate')
@section('breadcrumb')
    Pemilik Kost / Data Kost / <strong class="text-stone-800">{{ $kost ? 'Edit' : 'Tambah' }}</strong>
@endsection

@section('sidebar')
    @include('pemilik._sidebar')
@endsection

@section('content')
<div class="max-w-4xl space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="font-serif text-3xl font-bold text-stone-900">{{ $kost ? 'Edit Data Kost' : 'Tambah Kost Baru' }}</h1>
            <p class="text-sm text-stone-500 mt-1">Lengkapi data untuk diajukan verifikasi.</p>
        </div>
        @if($kost && $kost->status_verifikasi === 'Perlu Perbaikan')
            <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">&bull; Perlu Perbaikan</span>
        @endif
    </div>

    @if($kost && $kost->status_verifikasi === 'Perlu Perbaikan' && $kost->catatan_admin)
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-xl text-xs">
            <strong>Catatan admin:</strong> {{ $kost->catatan_admin }}
        </div>
    @endif

    <!-- Form Data Kost -->
    <div class="bg-white rounded-2xl border border-cream-200 p-6">
        <form action="{{ $kost ? route('pemilik.kost.update', $kost->id_kost) : route('pemilik.kost.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($kost) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nama kost</label>
                    <input type="text" name="nama_kost" value="{{ old('nama_kost', $kost->nama_kost ?? '') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $kost->kecamatan ?? '') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Alamat lengkap</label>
                <input type="text" name="alamat" value="{{ old('alamat', $kost->alamat ?? '') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Tipe kost</label>
                    <select name="tipe_kost" required class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm bg-white">
                        @foreach(['Putra', 'Putri', 'Campur'] as $t)
                            <option value="{{ $t }}" {{ old('tipe_kost', $kost->tipe_kost ?? '') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Nomor WhatsApp</label>
                    <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $kost->no_whatsapp ?? '') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Link Google Maps</label>
                <input type="url" name="link_google_maps" value="{{ old('link_google_maps', $kost->link_google_maps ?? '') }}"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">{{ old('deskripsi', $kost->deskripsi ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Aturan kost</label>
                <textarea name="aturan" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">{{ old('aturan', $kost->aturan ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-2">Fasilitas Umum Kost</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @php $selectedFas = $kost ? $kost->fasilitas->pluck('id_fasilitas')->toArray() : []; @endphp
                    @foreach($fasilitasList as $fas)
                        <label class="flex items-center gap-2 text-xs text-stone-700">
                            <input type="checkbox" name="fasilitas[]" value="{{ $fas->id_fasilitas }}"
                                {{ in_array($fas->id_fasilitas, $selectedFas) ? 'checked' : '' }}
                                class="rounded border-cream-200 text-earth-600">
                            {{ $fas->nama_fasilitas }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-cream-100">
                <a href="{{ route('pemilik.dashboard') }}" class="px-4 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-100">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                    {{ $kost ? 'Simpan & Ajukan Verifikasi' : 'Simpan & Lanjutkan' }}
                </button>
            </div>
        </form>
    </div>

    @if($kost)
        <!-- Kelola Kamar -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-4">Tipe Kamar &amp; Ketersediaan</h2>

            <div class="space-y-3 mb-6">
                @foreach($kost->kamars as $kamar)
                    <div class="border border-cream-200 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <strong class="text-stone-800">{{ $kamar->tipe_kamar }}</strong>
                            <span class="text-xs text-stone-500 block">Total: {{ $kamar->jumlah_kamar }} kamar</span>
                        </div>
                        <form action="{{ route('pemilik.kamar.update', $kamar->id_kamar) }}" method="POST" class="flex flex-wrap items-center gap-2">
                            @csrf @method('PUT')
                            <input type="number" name="harga_sewa" value="{{ (int) $kamar->harga_sewa }}" class="w-32 px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                            <input type="number" name="jumlah_tersedia" value="{{ $kamar->jumlah_tersedia }}" min="0" max="{{ $kamar->jumlah_kamar }}" class="w-20 px-2.5 py-1.5 rounded-lg border border-cream-200 text-xs">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-earth-600 text-white text-xs font-semibold">Update</button>
                        </form>
                        <form action="{{ route('pemilik.kamar.destroy', $kamar->id_kamar) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('pemilik.kamar.store', $kost->id_kost) }}" method="POST" class="border-t border-cream-200 pt-5 space-y-4">
                @csrf
                <div>
                    <h3 class="font-serif text-base font-bold text-stone-900">Tambah Kamar</h3>
                    <p class="text-xs text-stone-500 mt-1">{{ $kost->nama_kost }} &middot; Lengkapi detail tipe kamar baru.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="tipe_kamar" class="block text-xs font-semibold text-stone-700 mb-1.5">Nama tipe kamar</label>
                        <input id="tipe_kamar" type="text" name="tipe_kamar" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Kamar Standar" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                    </div>
                    <div>
                        <label for="ukuran_kamar" class="block text-xs font-semibold text-stone-700 mb-1.5">Ukuran kamar</label>
                        <input id="ukuran_kamar" type="text" name="ukuran_kamar" value="{{ old('ukuran_kamar') }}" placeholder="Contoh: 12 m²" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                    </div>
                    <div>
                        <label for="harga_sewa" class="block text-xs font-semibold text-stone-700 mb-1.5">Harga sewa per bulan</label>
                        <div class="flex rounded-xl border border-cream-200 overflow-hidden">
                            <span class="px-3.5 py-2.5 bg-cream-50 text-sm text-stone-500 border-r border-cream-200">Rp</span>
                            <input id="harga_sewa" type="number" name="harga_sewa" value="{{ old('harga_sewa') }}" min="0" step="1000" placeholder="0" required
                                class="w-full px-3.5 py-2.5 text-sm focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label for="jumlah_kamar" class="block text-xs font-semibold text-stone-700 mb-1.5">Jumlah kamar</label>
                        <input id="jumlah_kamar" type="number" name="jumlah_kamar" value="{{ old('jumlah_kamar', 1) }}" min="1" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-xs font-semibold text-stone-700 mb-1.5">Deskripsi singkat</label>
                    <textarea id="deskripsi_singkat" name="deskripsi_singkat" rows="3" maxlength="500" placeholder="Ceritakan detail kamar, seperti kondisi dan fasilitas utama." required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 text-sm">{{ old('deskripsi_singkat') }}</textarea>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-stone-700 mb-2">Fasilitas kamar</span>
                    <div class="flex flex-wrap gap-2">
                        @php $selectedKamarFasilitas = (array) old('fasilitas_kamar', []); @endphp
                        @foreach($fasilitasList as $fas)
                            <label class="inline-flex items-center gap-2 px-3 py-2 rounded-full border border-cream-200 bg-white text-xs text-stone-700 cursor-pointer has-[:checked]:border-earth-600 has-[:checked]:bg-cream-100 has-[:checked]:text-earth-700">
                                <input type="checkbox" name="fasilitas_kamar[]" value="{{ $fas->id_fasilitas }}"
                                    {{ in_array($fas->id_fasilitas, $selectedKamarFasilitas) ? 'checked' : '' }}
                                    class="rounded border-cream-300 text-earth-600 focus:ring-earth-600">
                                {{ $fas->nama_fasilitas }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('pemilik.kost.edit', $kost->id_kost) }}"
                        class="px-4 py-2.5 rounded-xl border border-cream-200 text-xs font-semibold text-stone-700 hover:bg-cream-50">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-earth-600 text-white text-xs font-semibold hover:bg-earth-700 transition">
                        Simpan Kamar
                    </button>
                </div>
            </form>
        </div>

        <!-- Kelola Foto -->
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-4">Galeri Foto Kost</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
                @foreach($kost->fotos as $foto)
                    <div class="relative rounded-xl overflow-hidden border border-cream-200">
                        <img src="{{ $foto->url }}" class="w-full h-28 object-cover">
                        <form action="{{ route('pemilik.foto.destroy', $foto->id_foto) }}" method="POST" class="absolute top-1.5 right-1.5">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-2 py-0.5 rounded bg-red-600 text-white text-[10px] font-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('pemilik.foto.store', $kost->id_kost) }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label class="block text-xs text-stone-500 mb-1">Upload Foto</label>
                    <input type="file" name="foto" accept="image/*" required class="max-w-full rounded-xl border border-cream-200 bg-white px-2 py-1.5 text-xs text-stone-600 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-earth-600 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-earth-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-earth-700">
                </div>
                <div>
                    <label class="block text-xs text-stone-500 mb-1">Jenis</label>
                    <select name="jenis_foto" class="px-3 py-1.5 rounded-lg border border-cream-200 text-xs bg-white">
                        <option value="utama">Foto Utama</option>
                        <option value="kost">Area Kost</option>
                        <option value="kamar">Kamar</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-earth-600 text-white text-xs font-semibold">Unggah Foto</button>
            </form>
        </div>
    @endif
</div>
@endsection
