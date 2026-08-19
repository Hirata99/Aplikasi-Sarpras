@props(['title' => 'SiPas - Sistem Pengaduan Sekolah'])

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title>{{ $title }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#FAFAFA] text-slate-800 flex flex-col min-h-full selection:bg-indigo-500 selection:text-white antialiased">

    <div class="fixed top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-80 bg-gradient-to-b from-indigo-100/70 via-purple-50/40 to-transparent blur-3xl -z-10 pointer-events-none"></div>

    <header x-data="{ open: false }" class="sticky top-4 sm:top-6 z-50 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        <div class="bg-white/90 backdrop-blur-2xl border border-slate-200/80 shadow-xl shadow-slate-900/5 rounded-2xl px-5 py-3.5 sm:px-7 sm:py-4 transition-all duration-300">
            <div class="flex items-center justify-between gap-4">
                
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group select-none cursor-pointer">
                    <img 
                        src="images/SiPas.png" 
                        alt="Logo SiPas" 
                        class="h-12 sm:h-14 w-auto object-contain block group-hover:scale-105 transition-transform duration-300 shrink-0"
                    >
                    
                    <div class="flex flex-col justify-center" x-data="{ showSi: false, showPas: false }" x-init="setTimeout(() => showSi = true, 100); setTimeout(() => showPas = true, 400);">
                        <div class="font-black text-slate-900 tracking-tight leading-none text-2xl sm:text-3xl flex items-center gap-0.5">
                            <span 
                                x-show="showSi"
                                x-transition:enter="transition ease-out duration-300 transform"
                                x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="inline-block"
                            >Si</span>

                            <span 
                                x-show="showPas"
                                x-transition:enter="transition ease-out duration-300 transform"
                                x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                class="text-indigo-600 inline-block"
                            >Pas.</span>
                        </div>
                        <span class="text-[11px] sm:text-[12px] font-bold tracking-wider text-slate-400 uppercase mt-1">Pengaduan Sekolah</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1 bg-slate-100/90 p-1.5 rounded-2xl text-base font-medium text-slate-600 border border-slate-200/70 shadow-inner">
                    <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('home') ? 'bg-white text-indigo-600 shadow-sm font-bold' : 'hover:text-slate-900 hover:bg-slate-200/60' }}">
                        Beranda
                    </a>
                    
                    <a href="{{ route('public.stats') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('public.stats') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        Statistik & Saran
                    </a>

                    <a href="{{ route('about') }}" class="px-3.5 py-1.5 rounded-lg transition-all {{ request()->routeIs('about') ? 'bg-white text-indigo-600 shadow-xs' : 'hover:text-slate-900' }}">
                        Tentang
                    </a>
                    <a href="{{ route('contact') }}" class="px-5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-white text-indigo-600 shadow-sm font-bold' : 'hover:text-slate-900 hover:bg-slate-200/60' }}">
                        Kontak
                    </a>
                    <a href="{{ route('faq') }}" class="px-5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('faq') ? 'bg-white text-indigo-600 shadow-sm font-bold' : 'hover:text-slate-900 hover:bg-slate-200/60' }}">
                        FAQ
                    </a>
                    <a href="{{ route('penilaian') }}" class="flex items-center gap-2 px-5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('penilaian') ? 'bg-white text-indigo-600 shadow-sm font-bold' : 'hover:text-slate-900 hover:bg-slate-200/60' }}">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
    </svg>
    <span>Penilaian</span>
</a>

<a href="{{ route('penilaian') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('penilaian') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-700 hover:bg-slate-50' }}">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
    </svg>
    Penilaian Layanan
</a>
                </nav>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-3">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                               class="inline-flex items-center justify-center px-6 py-3 text-base font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-lg shadow-indigo-500/25 transition-all select-none">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-3 text-base font-bold text-slate-700 hover:text-indigo-600 transition select-none rounded-xl hover:bg-slate-100">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" 
                               class="inline-flex items-center justify-center px-6 py-3 text-base font-bold text-white bg-slate-900 hover:bg-slate-800 active:scale-95 rounded-xl shadow-md transition-all select-none">
                                Daftar
                            </a>
                        @endauth
                    </div>

                    <button @click="open = !open" 
                            type="button" 
                            class="md:hidden p-3 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition-colors focus:outline-none" 
                            aria-label="Toggle Navigation">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

            </div>

            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 @click.outside="open = false" 
                 class="md:hidden pt-4 pb-2 border-t border-slate-100 mt-4 space-y-2"
                 style="display: none;">
                
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-700 hover:bg-slate-50' }}">
                    Beranda
                </a>

                <a href="{{ route('public.stats') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('public.stats') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    Statistik & Saran
                </a>

                <a href="{{ route('about') }}" class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request()->routeIs('about') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50' }}">
                    Tentang
                </a>
                <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-700 hover:bg-slate-50' }}">
                    Kontak
                </a>
                <a href="{{ route('faq') }}" class="block px-4 py-3 rounded-xl text-base font-bold {{ request()->routeIs('faq') ? 'bg-indigo-50 text-indigo-600' : 'text-slate-700 hover:bg-slate-50' }}">
                    FAQ
                </a>

                <div class="pt-3 border-t border-slate-100 flex flex-col gap-2.5 sm:hidden">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                           class="w-full text-center px-4 py-3.5 text-base font-bold text-white bg-indigo-600 rounded-xl shadow-md">
                            Dashboard
                        </a>
                    @else
                        <div class="grid grid-cols-2 gap-3 pt-1">
                            <a href="{{ route('login') }}" class="w-full text-center px-4 py-3.5 text-base font-bold text-slate-700 bg-slate-100 rounded-xl">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="w-full text-center px-4 py-3.5 text-base font-bold text-white bg-slate-900 rounded-xl">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

        </div>
    </header>

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6 sm:pt-10 pb-12 sm:pb-16">
        
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="mb-6 sm:mb-8 p-4 rounded-2xl bg-white border border-emerald-100 shadow-lg shadow-emerald-500/5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-slate-700">
                        {{ session('success') }}
                    </p>
                </div>
                <button @click="show = false" class="text-slate-400 hover:text-slate-600 p-1 font-bold text-lg leading-none">&times;</button>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mt-auto border-t border-slate-200/70 bg-white/60 backdrop-blur-md py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-sm font-medium text-slate-500 text-center sm:text-left">
            <div class="flex items-center justify-center gap-2">
                <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                <p>&copy; {{ date('Y') }} <span class="font-bold text-slate-800">SiPas</span> (Sistem Pengaduan Sekolah). Hak Cipta Dilindungi.</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 text-xs sm:text-sm">
                <a href="{{ route('about') }}" class="hover:text-indigo-600 transition">Kebijakan Privasi</a>
                <a href="{{ route('faq') }}" class="hover:text-indigo-600 transition">Pusat Bantuan</a>
                <a href="{{ route('contact') }}" class="hover:text-indigo-600 transition">Hubungi Kami</a>
            </div>
        </div>
    </footer>

</body>
</html>