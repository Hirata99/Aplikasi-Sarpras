<x-layouts.public :title="'Tentang Kami - Sistem Pengaduan Sekolah'">

    <div class="px-4 sm:px-6 lg:px-8 py-8 sm:py-12 antialiased">
        
        <!-- Header Section -->
        <div class="max-w-3xl mx-auto text-center space-y-3 sm:space-y-4 mb-8 sm:mb-14">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100/80 text-[11px] sm:text-xs font-semibold text-indigo-700 shadow-xs select-none">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Mengenal Layanan Kami</span>
            </div>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.2] sm:leading-tight">
                Mewujudkan Lingkungan Belajar yang <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-violet-600 to-indigo-800">Aman & Transparan</span>
            </h1>
            <p class="text-xs sm:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto px-2 sm:px-0">
                Layanan ini hadir sebagai jembatan komunikasi antara siswa, orang tua, dan pihak pengelola sekolah untuk menyampaikan saran, keluhan, serta laporan secara terstruktur dan aman.
            </p>
        </div>

        <!-- Core Values / Highlights Grid -->
        <div class="max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 mb-10 sm:mb-16">
            
            <!-- Pillar 1: Anonimitas & Privasi -->
            <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-300 group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-rose-600 group-hover:text-white transition-all duration-300 shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-2">Privasi & Anonimitas</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Khusus kasus sensitif seperti <em>perundungan (bullying)</em>, pelapor dapat memilih jalur anonim tanpa khawatir identitasnya terungkap.
                    </p>
                </div>
            </div>

            <!-- Pillar 2: Terstruktur & Responsif -->
            <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-300 group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-2">Proses Terstruktur</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Setiap laporan yang masuk akan dikategorikan secara otomatis dan ditinjau langsung oleh tim pengelola sekolah yang berwenang.
                    </p>
                </div>
            </div>

            <!-- Pillar 3: Pemantauan Real-time -->
            <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-300 group flex flex-col justify-between sm:col-span-2 lg:col-span-1">
                <div>
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-2">Transparansi Status</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pelapor dapat memantau perkembangan tindak lanjut pengaduan, mulai dari tahap verifikasi hingga penanganan selesai.
                    </p>
                </div>
            </div>

        </div>

        <!-- Call to Action Banner -->
        <div class="max-w-5xl mx-auto p-6 sm:p-8 lg:p-10 rounded-2xl sm:rounded-3xl bg-slate-900 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl shadow-slate-900/10">
            <div class="space-y-1.5 sm:space-y-2 text-center md:text-left">
                <h3 class="text-lg sm:text-xl font-bold leading-snug">Punya aspirasi atau laporan terkait sekolah?</h3>
                <p class="text-xs sm:text-sm text-slate-300 max-w-xl leading-relaxed">
                    Mari bersama-sama menjaga lingkungan sekolah agar tetap kondusif, aman, dan nyaman untuk semua orang.
                </p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:flex items-center gap-3 w-full md:w-auto shrink-0">
                <a href="{{ route('register') }}" 
                   class="w-full md:w-auto inline-flex items-center justify-center px-5 py-3 text-xs sm:text-sm font-semibold text-slate-900 bg-white hover:bg-slate-100 active:scale-95 rounded-xl transition-all duration-150 text-center select-none -webkit-tap-highlight-color-transparent">
                    Buat Laporan
                </a>
                <a href="{{ route('contact') }}" 
                   class="w-full md:w-auto inline-flex items-center justify-center px-5 py-3 text-xs sm:text-sm font-semibold text-white bg-slate-800 hover:bg-slate-700 active:scale-95 border border-slate-700 rounded-xl transition-all duration-150 text-center select-none -webkit-tap-highlight-color-transparent">
                    Hubungi Kami
                </a>
            </div>
        </div>

    </div>

</x-layouts.public>