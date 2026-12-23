<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — KostMate')</title>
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
                        cream: { 50: '#FAF8F2', 100: '#F5EFE4', 200: '#E8E2D5' },
                        earth: { 500: '#9A7B4F', 600: '#8B6E43', 700: '#7C6038', 800: '#5C4627' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-cream-50 text-stone-800 min-h-screen flex font-sans antialiased">

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="dashboardSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-earth-700 text-cream-50 flex flex-col shrink-0 transform -translate-x-full lg:static lg:translate-x-0 transition-transform duration-200">
        <div class="px-6 pt-6 pb-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-white/15 text-white flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
                </div>
                <span class="text-base font-bold tracking-tight text-white">KostMate</span>
            </a>
            <div class="mt-4 text-[10px] font-bold uppercase tracking-widest text-cream-200/70">
                @if(auth()->user()->isAdmin())
                    ADMINISTRATOR
                @elseif(auth()->user()->isPemilik())
                    PEMILIK KOST
                @else
                    MAHASISWA
                @endif
            </div>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-1 text-sm">
            @yield('sidebar')
        </nav>

        <div class="p-4 space-y-3">
            <div class="p-3.5 rounded-xl bg-white/10 border border-white/15 text-xs">
                <strong class="text-white block mb-1">Butuh bantuan?</strong>
                <p class="text-cream-200/80 text-[11px] leading-relaxed">Hubungi tim KostMate untuk bantuan pengelolaan.</p>
            </div>
            <a href="{{ route('home') }}" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-cream-100 hover:bg-white/10 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Kembali ke Beranda
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-medium text-cream-100 hover:bg-white/10 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-cream-50 border-b border-cream-200 px-4 lg:px-8 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" aria-label="Buka menu"
                    class="lg:hidden p-2 -ml-1 rounded-xl border border-cream-200 bg-white text-stone-700 hover:bg-cream-100 transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="text-xs text-stone-500 truncate">
                    @yield('breadcrumb', 'Dashboard')
                </div>
            </div>

            <div class="flex items-center gap-3">
                @php
                    $initials = collect(explode(' ', auth()->user()->nama))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                @endphp
                <div class="w-9 h-9 rounded-full bg-cream-100 border border-cream-200 text-earth-700 flex items-center justify-center text-xs font-bold">
                    {{ $initials }}
                </div>
                <div class="text-xs leading-tight hidden sm:block">
                    <strong class="text-stone-800 block">{{ auth()->user()->nama }}</strong>
                    <span class="text-stone-400">{{ ucfirst(auth()->user()->peran) }}</span>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 lg:p-8">
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('dashboardSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
