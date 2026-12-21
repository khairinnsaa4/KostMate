<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KostMate — Cari Kost Nyaman & Terpercaya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        cream: {
                            50: '#FAF8F2',
                            100: '#F5EFE4',
                            200: '#E8E2D5',
                        },
                        earth: {
                            500: '#9A7B4F',
                            600: '#8B6E43',
                            700: '#7C6038',
                            800: '#5C4627',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream-50 text-stone-800 min-h-screen flex flex-col font-sans antialiased">

    <nav class="bg-cream-50/95 backdrop-blur border-b border-cream-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-earth-600 text-white flex items-center justify-center font-bold shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                </div>
                <span class="text-lg font-bold tracking-tight text-stone-800">KostMate</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-earth-700 border-b-2 border-earth-600 pb-0.5 font-semibold' : 'text-stone-600 hover:text-earth-700' }} transition">Beranda</a>
                <a href="{{ route('kost.cari') }}" class="{{ request()->routeIs('kost.cari') || request()->routeIs('kost.show') ? 'text-earth-700 border-b-2 border-earth-600 pb-0.5 font-semibold' : 'text-stone-600 hover:text-earth-700' }} transition">Cari Kost</a>
                <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'text-earth-700 border-b-2 border-earth-600 pb-0.5 font-semibold' : 'text-stone-600 hover:text-earth-700' }} transition">Tentang Kami</a>
            </div>

            <div class="flex items-center gap-2.5 text-sm font-medium">
                @auth
                    @if(auth()->user()->isMahasiswa())
                        <a href="{{ route('mahasiswa.dashboard') }}" class="px-3.5 py-2 rounded-lg border border-cream-200 bg-white text-stone-700 hover:bg-cream-100 transition inline-flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-earth-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                            </span>
                            <span>{{ auth()->user()->nama }}</span>
                        </a>
                    @elseif(auth()->user()->isPemilik())
                        <a href="{{ route('pemilik.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-earth-600 text-white hover:bg-earth-700 transition inline-flex items-center gap-2">
                            <span>{{ auth()->user()->nama }} (Dashboard)</span>
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-lg bg-earth-600 text-white hover:bg-earth-700 transition inline-flex items-center gap-2">
                            <span>{{ auth()->user()->nama }} (Dashboard)</span>
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-lg border border-cream-200 bg-white text-stone-700 hover:bg-cream-100 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg border border-cream-200 bg-white text-stone-700 hover:bg-cream-100 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-earth-600 text-white hover:bg-earth-700 transition shadow-sm">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer id="tentang-kami" class="bg-earth-700 text-cream-100 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="w-8 h-8 rounded-lg bg-white/15 text-white flex items-center justify-center mb-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                </div>
                <span class="text-base font-bold text-white block">KostMate</span>
                <p class="text-xs text-cream-200/80 mt-2 leading-relaxed">
                    Platform pencarian kost untuk mahasiswa dan pemilik kost. Informasi lengkap, lokasi jelas, dan proses booking yang rapi.
                </p>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Jelajahi</h4>
                <ul class="space-y-2 text-xs text-cream-200/80">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('kost.cari') }}" class="hover:text-white">Cari Kost</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-white">Tentang Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Akun</h4>
                <ul class="space-y-2 text-xs text-cream-200/80">
                    <li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">Daftar</a></li>
                    <li><a href="{{ route('mahasiswa.bookings') }}" class="hover:text-white">Riwayat Booking</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3">Kontak</h4>
                <ul class="space-y-2 text-xs text-cream-200/80">
                    <li>halo@kostmate.id</li>
                    <li>+62 812-0000-0000</li>
                    <li>Lhokseumawe, Aceh</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row justify-between items-center text-[11px] text-cream-200/70">
                <span>&copy; {{ date('Y') }} KostMate. Hak cipta dilindungi.</span>
                <span>Find Your Space, Feel at Home.</span>
            </div>
        </div>
    </footer>

</body>
</html>
