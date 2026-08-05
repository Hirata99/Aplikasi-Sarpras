<x-layouts.public :title="'Beranda - Sistem Pengaduan Sekolah'">

    <!-- Background Decorative Elements -->
    <div class="relative overflow-hidden bg-slate-50/50 pb-12 sm:pb-16 lg:pb-24 antialiased">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[350px] sm:h-[500px] bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-indigo-100/70 via-slate-50/50 to-transparent pointer-events-none"></div>

        <!-- HERO SECTION -->
        <section class="relative pt-8 pb-10 sm:pt-16 sm:pb-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto space-y-4 sm:space-y-6">
                
                <!-- Hero Pill Badge -->
                <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-indigo-50 border border-indigo-200/60 text-[11px] sm:text-xs font-semibold text-indigo-700 shadow-xs backdrop-blur-sm select-none">
                    <span class="relative flex h-2 w-2 shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                    </span>
                    <span class="truncate">Layanan Aspirasi & Pengaduan Digital Sekolah</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-2xl sm:text-4xl lg:text-6xl font-black tracking-tight text-slate-900 leading-[1.2] sm:leading-[1.15]">
                    Sampaikan Laporan Anda Demi <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-violet-600 to-indigo-800">Sekolah yang Aman</span>
                </h1>

                <!-- Description -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto font-normal px-2 sm:px-0">
                    Wadah resmi penyampaian aspirasi, fasilitas rusak, hingga tindakan bullying secara online. Suara Anda penting untuk kenyamanan belajar bersama.
                </p>

                <!-- Call to Actions (Optimized for Android & macOS/iOS Safari) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-2 max-w-xl mx-auto w-full">
                    <!-- Tombol 1 (Kiri) -->
                    <a href="{{ route('register') }}" 
                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 text-xs sm:text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 active:scale-[0.98] rounded-xl shadow-lg shadow-indigo-500/20 transition-all duration-150 text-center select-none -webkit-tap-highlight-color-transparent">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="truncate">Buat Laporan Baru</span>
                    </a>

                    <!-- Tombol 2 (Kanan) -->
                    <a href="{{ route('bullying.create') }}" 
                       class="w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 text-xs sm:text-sm font-semibold text-rose-700 bg-rose-50/80 hover:bg-rose-100 active:bg-rose-200/80 border border-rose-200/80 rounded-xl transition-all duration-150 text-center select-none -webkit-tap-highlight-color-transparent">
                        <span class="relative flex h-2 w-2 shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                        </span>
                        <span class="truncate">Lapor Bullying (100% Anonim)</span>
                    </a>
                </div>

            </div>
        </section>

        <!-- STATS COUNTER BAR -->
        <section class="max-w-5xl mx-auto px-4 sm:px-6 mb-12 sm:mb-16">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-0 p-4 sm:p-6 bg-white/80 backdrop-blur-md rounded-2xl border border-slate-200/80 shadow-xs text-center divide-y lg:divide-y-0 divide-slate-100 lg:divide-x lg:divide-slate-100">
                <div class="py-2 px-2">
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-indigo-600">100%</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Rahasia & Safe</div>
                </div>
                <div class="py-2 px-2">
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-indigo-600">&lt; 24 Jam</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Respon Awal</div>
                </div>
                <div class="py-2 px-2 pt-4 lg:pt-2">
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-indigo-600">Terintegrasi</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Tim BK & Tim Sarpras</div>
                </div>
                <div class="py-2 px-2 pt-4 lg:pt-2">
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-indigo-600">Real-Time</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Tracking Status</div>
                </div>
            </div>
        </section>

        <!-- WORKFLOW SECTION -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 sm:mb-20">
            <div class="text-center max-w-xl mx-auto mb-8 sm:mb-10">
                <span class="px-3 py-1 text-xs font-bold tracking-widest text-indigo-600 uppercase bg-indigo-50 rounded-md">Alur Kerja</span>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900 mt-2">Bagaimana Laporan Diproses?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center mb-4">1</div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Kirim Pengaduan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Tulis detail kejadian, lampirkan bukti foto jika ada, lalu kirim secara publik atau anonim.</p>
                </div>
                <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center mb-4">2</div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Verifikasi Pihak Sekolah</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Petugas admin/guru konseling memvalidasi laporan dan mengarahkan ke divisi terkait.</p>
                </div>
                <div class="p-5 sm:p-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:border-indigo-200 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 font-bold flex items-center justify-center mb-4">3</div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Tindak Lanjut & Selesai</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">Masalah ditangani di lapangan. Pelapor dapat memantau progres langsung melalui sistem.</p>
                </div>
            </div>
        </section>

        <!-- CATEGORIES SECTION -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16 sm:mb-20">
            <div class="text-center max-w-xl mx-auto mb-8 sm:mb-10">
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900">Kategori Layanan Laporan</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1.5 sm:mt-2">Pilih jenis pengaduan sesuai dengan permasalahan yang Anda temui</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                <!-- Card 1 -->
                <div class="p-5 bg-white rounded-xl border border-slate-200/80 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Fasilitas & Sarpras</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kerusakan AC, meja, fasilitas olahraga, atau sarana laboratorium.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="p-5 bg-white rounded-xl border border-slate-200/80 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Bullying</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Tindakan kekerasan fisik, verbal, atau cyberbullying.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="p-5 bg-white rounded-xl border border-slate-200/80 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Kebersihan & Lingkungan</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kebersihan toilet, area kantin, pengelolaan sampah, dan lingkungan sekolah.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ SECTION -->
        <section class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="p-5 sm:p-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs">
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 mb-4 sm:mb-6 text-center">Pertanyaan Yang Sering Diajukan (FAQ)</h3>
                <div class="space-y-3 sm:space-y-4">
                    <details class="group py-2.5 sm:py-3 border-b border-slate-100">
                        <summary class="flex justify-between items-center font-semibold cursor-pointer text-xs sm:text-sm text-slate-800 list-none gap-2 select-none">
                            <span>Apakah identitas saya akan ketahuan jika melapor Bullying?</span>
                            <span class="transition-transform duration-200 group-open:rotate-180 shrink-0">+</span>
                        </summary>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Tidak. Fitur Lapor Bullying dirancang khusus anonim. Sistem tidak mencatat data identitas pribadi Anda pada jenis laporan ini.
                        </p>
                    </details>
                    <details class="group py-2.5 sm:py-3 border-b border-slate-100">
                        <summary class="flex justify-between items-center font-semibold cursor-pointer text-xs sm:text-sm text-slate-800 list-none gap-2 select-none">
                            <span>Berapa lama laporan saya ditindaklanjuti?</span>
                            <span class="transition-transform duration-200 group-open:rotate-180 shrink-0">+</span>
                        </summary>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Laporan akan diverifikasi oleh Admin dalam kurun waktu maksimal 1x24 jam pada hari kerja sekolah.
                        </p>
                    </details>
                    <details class="group py-2.5 sm:py-3">
                        <summary class="flex justify-between items-center font-semibold cursor-pointer text-xs sm:text-sm text-slate-800 list-none gap-2 select-none">
                            <span>Siapa saja yang bisa melihat status pengaduan saya?</span>
                            <span class="transition-transform duration-200 group-open:rotate-180 shrink-0">+</span>
                        </summary>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                            Hanya Anda (pelapor) dan tim admin/petugas penanggung jawab di sekolah yang memiliki akses ke detail pengaduan.
                        </p>
                    </details>
                </div>
            </div>
        </section>

    </div>

</x-layouts.public>