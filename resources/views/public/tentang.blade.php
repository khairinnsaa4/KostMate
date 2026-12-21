@extends('layouts.app')

@section('title', 'Tentang Kami — KostMate')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8">
    <!-- Breadcrumb -->
    <div class="text-xs text-stone-400 mb-3">
        <a href="{{ route('home') }}" class="hover:text-earth-700">Beranda</a>
        <span class="mx-1.5">/</span>
        <span class="text-stone-700 font-medium">Tentang Kami</span>
    </div>

    <!-- Hero Section -->
    <div class="bg-white rounded-3xl border border-cream-200 p-8 sm:p-12 mb-10">
        <span class="inline-block px-3 py-1 rounded-full bg-cream-100 border border-cream-200 text-earth-700 text-xs font-semibold mb-4">
            Tentang KostMate
        </span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-stone-900 max-w-2xl leading-tight">
            Membantu Mahasiswa Menemukan Kost Nyaman di Lhokseumawe
        </h1>
        <p class="text-sm sm:text-base text-stone-600 mt-4 max-w-2xl leading-relaxed">
            KostMate adalah platform pencarian kost yang dirancang khusus untuk memudahkan mahasiswa dan perantau di Kota Lhokseumawe menemukan hunian yang aman, strategis, dan sesuai anggaran — lengkap dengan detail fasilitas, lokasi peta, serta kontak langsung pemilik kost.
        </p>
    </div>

    <!-- Keunggulan Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="w-10 h-10 rounded-xl bg-cream-100 text-earth-700 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-2">Fokus Area Lhokseumawe</h2>
            <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                Mencakup kost di kecamatan Banda Sakti, Muara Satu, Muara Dua, hingga Blang Mangat — dekat Unimal, PNL, dan IAIN Lhokseumawe.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="w-10 h-10 rounded-xl bg-cream-100 text-earth-700 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-2">Terverifikasi & Transparan</h2>
            <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                Setiap kost melalui proses verifikasi admin terlebih dahulu sebelum tayang, lengkap dengan foto, aturan, dan ketersediaan kamar.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-cream-200 p-6">
            <div class="w-10 h-10 rounded-xl bg-cream-100 text-earth-700 flex items-center justify-center mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            </div>
            <h2 class="font-serif text-lg font-bold text-stone-900 mb-2">Booking & Kontak Langsung</h2>
            <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                Ajukan booking kamar secara rapi melalui website atau hubungi pemilik kost langsung via WhatsApp tanpa perantara.
            </p>
        </div>
    </div>

    <!-- CTA -->
    <div class="bg-cream-100 rounded-3xl border border-cream-200 p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif text-2xl font-bold text-stone-900">Siap mencari kost idealmu?</h2>
            <p class="text-sm text-stone-600 mt-1">Jelajahi pilihan kost di Lhokseumawe sesuai lokasi, tipe, dan fasilitas.</p>
        </div>
        <a href="{{ route('kost.cari') }}" class="inline-block px-6 py-3 rounded-xl bg-earth-600 text-white text-sm font-semibold hover:bg-earth-700 transition text-center shrink-0">
            Cari Kost Sekarang
        </a>
    </div>
</div>
@endsection
