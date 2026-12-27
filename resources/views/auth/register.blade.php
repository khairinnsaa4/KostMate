<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — KostMate</title>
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
            <h2 class="font-serif text-4xl font-bold leading-tight">Satu akun untuk cari, booking, dan kelola kost.</h2>
            <p class="text-sm text-white/80 mt-3">Find Your Space, Feel at Home.</p>
        </div>
    </div>

    <!-- Right Form -->
    <div class="flex items-center justify-center p-8 sm:p-12">
        <div class="w-full max-w-md">
            <span class="text-[11px] font-bold uppercase tracking-widest text-earth-600">BUAT AKUN BARU</span>
            <h1 class="font-serif text-3xl font-bold text-stone-900 mt-1">Daftar ke KostMate</h1>
            <p class="text-sm text-stone-500 mt-1 mb-6">Pilih peran dan lengkapi data dirimu.</p>

            @if(isset($bookingKamar) && $bookingKamar)
                <div class="mb-5 p-3.5 rounded-xl bg-cream-100 border border-cream-200">
                    <p class="text-[11px] font-semibold text-stone-600">Buat akun mahasiswa untuk melanjutkan booking</p>
                    <p class="text-xs font-bold text-stone-800 mt-1">
                        {{ $bookingKamar->kost->nama_kost }} &middot; {{ $bookingKamar->tipe_kamar }}
                    </p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <fieldset>
                    <legend class="block text-xs font-semibold text-stone-700 mb-2">Daftar sebagai</legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-cream-200 bg-white text-xs font-medium text-stone-700 cursor-pointer has-[:checked]:border-earth-600 has-[:checked]:bg-cream-50">
                            <input type="radio" name="peran" value="mahasiswa" required
                                {{ old('peran', 'mahasiswa') === 'mahasiswa' ? 'checked' : '' }}
                                class="text-earth-600 focus:ring-earth-600 shrink-0">
                            <span class="w-9 h-9 rounded-lg bg-cream-100 text-earth-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 11.1v4.1c3.2 2.8 7.8 2.8 11 0v-4.1M21.5 9v5"/>
                                </svg>
                            </span>
                            <span>Mahasiswa</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-cream-200 bg-white text-xs font-medium text-stone-700 cursor-pointer has-[:checked]:border-earth-600 has-[:checked]:bg-cream-50">
                            <input type="radio" name="peran" value="pemilik" required
                                {{ old('peran') === 'pemilik' ? 'checked' : '' }}
                                class="text-earth-600 focus:ring-earth-600 shrink-0">
                            <span class="w-9 h-9 rounded-lg bg-cream-100 text-earth-700 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 21v-4h4v4"/>
                                </svg>
                            </span>
                            <span>Pemilik Kost</span>
                        </label>
                    </div>
                    @error('peran')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Nama lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Rina Putri" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812 3456 7890" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Password</label>
                        <input id="regPassword" type="password" name="password" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Konfirmasi password</label>
                        <input id="regPasswordConf" type="password" name="password_confirmation" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                        <p id="pwMismatchHint" class="hidden text-[11px] text-red-600 mt-1">Password tidak sama</p>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-earth-600 text-white font-semibold text-sm hover:bg-earth-700 transition shadow-sm">
                    Daftar
                </button>
            </form>

            <script>
                (function () {
                    const pw = document.getElementById('regPassword');
                    const conf = document.getElementById('regPasswordConf');
                    const hint = document.getElementById('pwMismatchHint');
                    if (!pw || !conf || !hint) return;
                    const check = () => {
                        const mismatch = conf.value.length > 0 && pw.value !== conf.value;
                        hint.classList.toggle('hidden', !mismatch);
                    };
                    pw.addEventListener('input', check);
                    conf.addEventListener('input', check);
                })();
            </script>

            <p class="text-center text-xs text-stone-500 mt-6">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-earth-700 font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</body>
</html>
