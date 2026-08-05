<x-layouts.public :title="'Kontak - Sistem Pengaduan Sekolah'">

    <!-- Page Header -->
    <div class="max-w-2xl mx-auto text-center space-y-3 mb-10">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100/80 text-xs font-semibold text-indigo-700 shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <span>Hubungi Kami</span>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
            Pusat Informasi & Layanan Kontak
        </h1>
        <p class="text-sm sm:text-base text-slate-600">
            Ada pertanyaan atau butuh bantuan mendesak? Silakan hubungi tim pengelola sekolah melalui saluran di bawah ini.
        </p>
    </div>

    <!-- Contact Bento Grid Cards -->
    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Card Email -->
        <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email Resmi</h3>
                <p class="text-base font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                    sekolah@example.sch.id
                </p>
                <p class="text-xs text-slate-500 mt-2">
                    Respon email diproses pada hari & jam kerja efektif.
                </p>
            </div>
            <a href="mailto:sekolah@example.sch.id" 
               class="mt-6 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-indigo-600 bg-indigo-50/80 hover:bg-indigo-100/80 rounded-xl transition-all">
                <span>Kirim Email</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <!-- Card Telepon -->
        <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                </div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Telepon / Fax</h3>
                <p class="text-base font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">
                    (0711) 123456
                </p>
                <p class="text-xs text-slate-500 mt-2">
                    Senin - Jumat | 07.00 - 15.00 WIB
                </p>
            </div>
            <a href="tel:0711123456" 
               class="mt-6 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-emerald-600 bg-emerald-50/80 hover:bg-emerald-100/80 rounded-xl transition-all">
                <span>Hubungi Sekarang</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>

        <!-- Card Alamat -->
        <div class="p-6 bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-violet-200 transition-all duration-300 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center mb-4 group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Alamat Kampus</h3>
                <p class="text-sm font-bold text-slate-900 group-hover:text-violet-600 transition-colors">
                    Jl. Pendidikan No. 1, Palembang
                </p>
                <p class="text-xs text-slate-500 mt-2">
                    Sumatera Selatan, Indonesia
                </p>
            </div>
            <div class="mt-6 pt-2 border-t border-slate-100">
                <span class="inline-flex items-center gap-1.5 text-xs text-slate-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Gedung Utama Sekolah
                </span>
            </div>
        </div>

    </div>

    <!-- Emergency Note Card -->
    <div class="max-w-4xl mx-auto mt-8 p-5 bg-gradient-to-r from-rose-50/80 via-white to-rose-50/80 rounded-2xl border border-rose-100 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900">Mengalami Kasus Bullying / Darurat?</h4>
                <p class="text-xs text-slate-600">Gunakan layanan aduan anonim untuk penanganan cepat dan rahasia.</p>
            </div>
        </div>
        <a href="{{ route('bullying.create') }}" 
           class="shrink-0 px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:scale-95 rounded-xl shadow-xs transition-all">
            Lapor Sekarang (Anonim)
        </a>
    </div>

</x-layouts.public>