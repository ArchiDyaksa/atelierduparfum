<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Atelier Du Parfum | My Fragrance Wardrobe')</title>
    <meta name="description" content="Koleksi dan kurasi parfum digital untuk kolektor dan pecinta haute parfumerie.">
    <link rel="icon" href="{{ asset('images/logo.png') }}">

    <!-- Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220%22%20viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🧴</text></svg>">

    <style>
        :root {
            --font-serif: 'Cormorant Garamond', Georgia, serif;
            --font-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --bg-body: #0d0e11;
            --surface-card: #14151a;
            --border-subtle: rgba(255, 255, 255, 0.08);
            --border-focus: rgba(255, 255, 255, 0.25);
            --accent-bone: #edeae4;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-body);
            color: #d4d4d8;
            overflow-x: hidden;
            letter-spacing: -0.01em;
        }

        .font-serif {
            font-family: var(--font-serif);
        }

        /* Subtle Luxury Glass */
        .glass-panel {
            background: rgba(20, 21, 26, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
        }

        .glass-panel-hover {
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-panel-hover:hover {
            background: rgba(26, 28, 35, 0.85);
            border-color: rgba(255, 255, 255, 0.16);
            transform: translateY(-2px);
        }

        .glass-header {
            background: rgba(13, 14, 17, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-subtle);
        }

        /* Minimal Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0d0e11;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #3f3f46;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#0d0e11] text-zinc-300 selection:bg-zinc-700 selection:text-white">

    <!-- Clean Editorial Navigation Header -->
    <header class="fixed top-0 left-0 right-0 z-50 glass-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 text-decoration-none group">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-15 h-10">
                    <div class="flex flex-col">
                        <span class="font-serif text-xl tracking-[0.18em] uppercase font-light text-zinc-100 group-hover:text-white transition-colors">
                            Atelier Du Parfum
                        </span>
                        <span class="text-[9px] tracking-[0.25em] uppercase text-zinc-400 font-medium">
                            Fragrance Archive
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-1.5">
                    <a href="{{ route('home') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('home') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Showcase
                    </a>
                    
                    <a href="{{ route('wardrobe') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('wardrobe*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Wardrobe
                    </a>

                    <a href="{{ route('top10') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('top10*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Top 10
                    </a>

                    <a href="{{ route('layering') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('layering*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Layering Studio
                    </a>

                    <a href="{{ route('sotd') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('sotd*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Jurnal SOTD
                    </a>

                    <a href="{{ route('wishlist') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('wishlist*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Wishlist
                    </a>

                    <a href="{{ route('analytics') }}" class="px-3.5 py-1.5 rounded-full text-xs font-medium tracking-wide transition-all {{ request()->routeIs('analytics*') ? 'text-white bg-white/[0.08] border border-white/15' : 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]' }}">
                        Analytics
                    </a>
                </nav>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button id="mobile-menu-btn" type="button" class="p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-white/5" aria-label="Toggle menu">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <line x1="4" y1="12" x2="20" y2="12"></line>
                            <line x1="4" y1="6" x2="20" y2="6"></line>
                            <line x1="4" y1="18" x2="20" y2="18"></line>
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/[0.08] bg-[#0d0e11]/95 backdrop-blur-xl px-4 pt-3 pb-6 space-y-1.5">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('home') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Showcase</a>
            <a href="{{ route('wardrobe') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('wardrobe*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Wardrobe</a>
            <a href="{{ route('top10') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('top10*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Top 10</a>
            <a href="{{ route('layering') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('layering*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Layering Studio</a>
            <a href="{{ route('sotd') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('sotd*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Jurnal SOTD</a>
            <a href="{{ route('wishlist') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('wishlist*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Wishlist</a>
            <a href="{{ route('analytics') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('analytics*') ? 'text-white bg-white/[0.08]' : 'text-zinc-400 hover:text-white' }}">Analytics</a>
            <div class="pt-2">
                <a href="{{ route('wardrobe') }}#tambah" class="w-full text-center block px-4 py-2 rounded-full text-xs font-medium text-zinc-900 bg-zinc-100 hover:bg-white">
                    + Tambah Botol Baru
                </a>
            </div>
        </div>
    </header>

    <!-- Global Toast / Alerts -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-24 right-6 z-50 flex items-center p-3.5 max-w-sm rounded-xl glass-panel border border-emerald-500/30 text-zinc-200 shadow-xl transition-all duration-300">
            <svg class="w-4 h-4 mr-2.5 text-emerald-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            <div class="text-xs">{{ session('success') }}</div>
            <button onclick="this.parentElement.remove()" class="ml-auto pl-3 text-zinc-400 hover:text-white">&times;</button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-success');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 400);
                }
            }, 3500);
        </script>
    @endif

    @if($errors->any())
        <div id="toast-error" class="fixed top-24 right-6 z-50 p-4 max-w-md rounded-xl glass-panel border border-rose-500/40 text-rose-200 shadow-2xl transition-all duration-300 bg-[#161314]">
            <div class="flex items-start">
                <svg class="w-4 h-4 mr-2.5 mt-0.5 text-rose-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <div class="flex-1">
                    <div class="text-xs font-semibold text-rose-300 mb-1">Peringatan: Gagal Menyimpan Data</div>
                    <ul class="text-[11px] space-y-0.5 list-disc list-inside text-rose-300/80">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="this.closest('#toast-error').remove()" class="ml-2 text-zinc-400 hover:text-white">&times;</button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-error');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 400);
                }
            }, 6000);
        </script>
    @endif

    <!-- Main Content Slot -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Quiet Luxury Minimal Footer -->
    <footer class="border-t border-white/[0.06] bg-[#090a0c] py-8 text-xs text-zinc-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                <span class="font-serif text-sm tracking-wider uppercase text-zinc-400 font-light">Atelier Du Parfum</span>
                <span class="text-zinc-700">•</span>
                <span class="text-zinc-500">Personal Olfactory Wardrobe</span>
            </div>
            <div class="flex items-center space-x-5 text-zinc-400">
                <a href="{{ route('wardrobe') }}" class="hover:text-zinc-200 transition-colors">Wardrobe</a>
                <a href="{{ route('layering') }}" class="hover:text-zinc-200 transition-colors">Layering</a>
                <a href="{{ route('sotd') }}" class="hover:text-zinc-200 transition-colors">SOTD</a>
                <a href="{{ route('wishlist') }}" class="hover:text-zinc-200 transition-colors">Wishlist</a>
                <a href="{{ route('analytics') }}" class="hover:text-zinc-200 transition-colors">Analytics</a>
            </div>
            <div class="text-zinc-600">
                &copy; {{ date('Y') }}
            </div>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
