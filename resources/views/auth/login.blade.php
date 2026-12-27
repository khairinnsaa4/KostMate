<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — KostMate</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-50 font-sans antialiased min-h-screen grid grid-cols-1 lg:grid-cols-2">
    <!-- Left Hero Image -->
    <div class="relative hidden lg:flex flex-col justify-between p-10 text-white bg-stone-900 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?auto=format&fit=crop&w=1200&q=80" alt="KostMate" class="absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="relative z-10 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-earth-600 text-white flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
            </div>
            <span class="text-lg font-bold">KostMate</span>
        </div>

        <div class="relative z-10 max-w-md mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur border border-white/25 text-xs mb-5">
                Kost terverifikasi
            </span>
            <h2 class="font-serif text-4xl font-bold leading-tight">Hunian nyaman dimulai dari pencarian yang tepat.</h2>
            <p class="text-sm text-white/80 mt-3">Find Your Space, Feel at Home.</p>
        </div>
    </div>

    <!-- Right Form -->
    <div class="flex items-center justify-center p-8 sm:p-12">
        <div class="w-full max-w-md">
            <span class="text-[11px] font-bold uppercase tracking-widest text-earth-600">SELAMAT DATANG KEMBALI</span>
            <h1 class="font-serif text-3xl font-bold text-stone-900 mt-1">Masuk ke KostMate</h1>
            <p class="text-sm text-stone-500 mt-1 mb-7">Masuk untuk mengajukan booking dan mengelola akunmu.</p>

            @if($bookingKamar)
                <div class="mb-5 p-3.5 rounded-xl bg-cream-100 border border-cream-200">
                    <p class="text-[11px] font-semibold text-stone-600">Masuk untuk melanjutkan booking</p>
                    <p class="text-xs font-bold text-stone-800 mt-1">
                        {{ $bookingKamar->kost->nama_kost }} &middot; {{ $bookingKamar->tipe_kamar }}
                    </p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                        class="w-full px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-earth-600">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-semibold text-stone-700">Password</label>
                    </div>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full px-4 py-2.5 rounded-xl border border-cream-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-earth-600">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-earth-600 text-white font-semibold text-sm hover:bg-earth-700 transition shadow-sm">
                    Masuk
                </button>
            </form>

            <div class="mt-5 p-3.5 rounded-xl bg-cream-100 border border-cream-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-2">Pintasan Akun Demo (password: <code>password</code>)</p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('mahasiswa@kostmate.id')"
                        class="px-2.5 py-2 rounded-lg bg-white border border-cream-200 text-xs font-semibold text-stone-700 hover:border-earth-600 hover:text-earth-700 transition">
                        Mahasiswa
                    </button>
                    <button type="button" onclick="fillDemo('pemilik@kostmate.id')"
                        class="px-2.5 py-2 rounded-lg bg-white border border-cream-200 text-xs font-semibold text-stone-700 hover:border-earth-600 hover:text-earth-700 transition">
                        Pemilik
                    </button>
                    <button type="button" onclick="fillDemo('admin@kostmate.id')"
                        class="px-2.5 py-2 rounded-lg bg-white border border-cream-200 text-xs font-semibold text-stone-700 hover:border-earth-600 hover:text-earth-700 transition">
                        Admin
                    </button>
                </div>
            </div>

            <script>
                function fillDemo(email) {
                    const emailInput = document.querySelector('input[name="email"]');
                    const passwordInput = document.querySelector('input[name="password"]');
                    if (emailInput && passwordInput) {
                        emailInput.value = email;
                        passwordInput.value = 'password';
                        passwordInput.focus();
                    }
                }
            </script>

            <p class="text-center text-xs text-stone-500 mt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="text-earth-700 font-bold hover:underline">Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>
