<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — KostMate</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { serif: ['"Playfair Display"', 'Georgia', 'serif'], sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { cream: { 50: '#FAF8F2', 100: '#F5EFE4', 200: '#E8E2D5' }, earth: { 600: '#8B6E43', 700: '#7C6038' } }
                }
            }
        }
    </script>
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

            @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 p-1 rounded-xl bg-cream-100 border border-cream-200">
                    <label class="cursor-pointer">
                        <input type="radio" name="peran" value="mahasiswa" class="peer sr-only" {{ old('peran', 'mahasiswa') === 'mahasiswa' ? 'checked' : '' }}>
                        <span class="block text-center py-2 rounded-lg text-xs font-semibold text-stone-600 peer-checked:bg-white peer-checked:text-stone-900 peer-checked:shadow-sm transition">
                            Mahasiswa
                        </span>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="peran" value="pemilik" class="peer sr-only" {{ old('peran') === 'pemilik' ? 'checked' : '' }}>
                        <span class="block text-center py-2 rounded-lg text-xs font-semibold text-stone-600 peer-checked:bg-white peer-checked:text-stone-900 peer-checked:shadow-sm transition">
                            Pemilik Kost
                        </span>
                    </label>
                </div>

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
                        <input type="password" name="password" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Konfirmasi password</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-cream-200 bg-white text-sm">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-earth-600 text-white font-semibold text-sm hover:bg-earth-700 transition shadow-sm">
                    Daftar
                </button>
            </form>

            <p class="text-center text-xs text-stone-500 mt-6">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-earth-700 font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</body>
</html>
