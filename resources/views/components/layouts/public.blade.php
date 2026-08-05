@props(['title' => 'Sistem Pengaduan Sekolah'])

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $title }}</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine.js untuk Mobile Menu Interaktif -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAFAFA] text-slate-800 flex flex-col min-h-full selection:bg-indigo-500 selection:text-white antialiased">

    <!-- Subtle Background Glows -->
    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-72 bg-gradient-to-b from-indigo-100/60 via-purple-50/30 to-transparent blur-3xl -z-10 pointer-events-none"></div>

    <!-- Floating Navigation Header dengan Alpine State -->
    <header x-data="{ open: false }" class="sticky top-3 sm:top-4 z-50 px-3 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        <div class="bg-white/90 backdrop-blur-xl border border-slate-200/80 shadow-md shadow-slate-200/40 rounded-2xl px-3.5 py-2.5 sm:px-6 transition-all duration-300">
            <div class="flex items-center justify-between">
                
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 group select-none -webkit-tap-highlight-color-transparent">
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold shadow-md shadow-indigo-500/20 group-hover:scale-105 transition-transform duration-200 shrink-0">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 tracking-tight leading-none text-sm sm:text-base">
                            Pengaduan<span class="text-indigo-600">.</span>
                        </span>
                        <span class="text-[9px] sm:text-[10px] font-semibold tracking-wider text-slate-400 uppercase">Sekolah</span>
                    </div>
                </a>

                <!-- Nav Links (Desktop) -->
                <nav class="hidden md:flex items-center gap-1 bg-slate-100/70 p-1 rounded-xl text-xs font-semibold text-slate-600 border border-slate-200/50">
                    <a href="{{ route('home') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('home') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        Beranda
                    </a>
                    <a href="{{ route('about') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('about') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        Tentang
                    </a>
                    <a href="{{ route('contact') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('contact') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        Kontak
                    </a>
                    <a href="{{ route('faq') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('faq') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        FAQ
                    </a>
                </nav>

                <!-- Right Actions & Mobile Toggle -->
                <div class="flex items-center gap-1.5 sm:gap-2">

                    <!-- Auth Actions (Desktop) -->
                    <div class="hidden sm:flex items-center gap-2">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                               class="inline-flex items-center justify-center px-4 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-md shadow-indigo-200 transition-all select-none -webkit-tap-highlight-color-transparent">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-3 py-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900 transition select-none">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center justify-center px-3.5 py-1.5 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 active:scale-95 rounded-xl shadow-xs transition-all select-none -webkit-tap-highlight-color-transparent">
                                Daftar
                            </a>
                        @endauth
                    </div>

                    <!-- Hamburger Button (Mobile Only) -->
                    <button @click="open = !open" 
                            type="button" 
                            class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 transition-colors focus:outline-none -webkit-tap-highlight-color-transparent" 
                            aria-label="Toggle Navigation">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                </div>

            </div>

            <!-- Mobile Menu Dropdown -->
            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 @click.outside="open = false" 
                 class="md:hidden pt-3 pb-2 border-t border-slate-100 mt-2 space-y-1">
                
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    Tentang
                </a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    Kontak
                </a>
                <a href="{{ route('faq') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('faq') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    FAQ
                </a>

                <!-- Auth Buttons inside Mobile Menu -->
                <div class="pt-2 border-t border-slate-100 flex flex-col gap-2 sm:hidden">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                           class="w-full text-center px-4 py-2 text-xs font-semibold text-white bg-indigo-600 rounded-xl shadow-xs">
                            Dashboard
                        </a>
                    @else
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('login') }}" class="w-full text-center px-3 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-xl">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="w-full text-center px-3 py-2 text-xs font-semibold text-white bg-slate-900 rounded-xl">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

        </div>
    </header>

    <!-- Main Content Body -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12 sm:pb-16">
        
        <!-- Modern Floating Success Notification -->
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="mb-6 sm:mb-8 p-3.5 sm:p-4 rounded-2xl bg-white border border-emerald-100 shadow-md shadow-emerald-500/5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-slate-700">
                        {{ session('success') }}
                    </p>
                </div>
                <button @click="show = false" class="text-slate-400 hover:text-slate-600 p-1 font-bold text-base">&times;</button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Minimalist Footer -->
    <footer class="mt-auto border-t border-slate-200/60 bg-white/50 backdrop-blur-md py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-medium text-slate-500 text-center sm:text-left">
            <div class="flex items-center justify-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></div>
                <p>&copy; {{ date('Y') }} Sistem Pengaduan Sekolah. All rights reserved.</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6">
                <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">Kebijakan Privasi</a>
                <a href="{{ route('faq') }}" class="hover:text-indigo-600 transition">Pusat Bantuan</a>
                <a href="{{ route('contact') }}" class="hover:text-indigo-600 transition">Hubungi Kami</a>
            </div>
        </div>
    </footer>

</body>
</html>