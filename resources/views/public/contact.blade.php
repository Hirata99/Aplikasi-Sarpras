<x-layouts.public :title="'Kontak - Sistem Pengaduan Sekolah'">

    <div class="space-y-12">

        <div class="max-w-3xl mx-auto text-center space-y-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-100/80 text-xs font-bold text-indigo-700 shadow-xs">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-600"></span>
                </span>
                <span>Pusat Layanan & Bantuan</span>
            </div>
            
            <h1 class="text-3xl font-black tracking-tight text-slate-900 sm:text-5xl">
                Ada Pertanyaan? <br class="hidden sm:inline">
                <span class="bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">Kami Siap Membantu Anda</span>
            </h1>
            
            <p class="text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Silakan hubungi tim pengelola sekolah melalui saluran kontak di bawah ini, atau kirimkan pesan langsung melalui formulir kontak kami.
            </p>
        </div>

        <!-- <div class="max-w-5xl mx-auto p-6 bg-gradient-to-r from-rose-500 via-rose-600 to-pink-600 rounded-3xl shadow-xl shadow-rose-500/15 text-white flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-xl pointer-events-none"></div>
            
            <div class="flex items-center gap-4 z-10">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-inner">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-md bg-white/20 text-[10px] font-extrabold uppercase tracking-widest text-white mb-1">Prioritas Utama</span>
                    <h3 class="text-lg font-bold">Mengalami Tindakan Bullying atau Kejadian Darurat?</h3>
                    <p class="text-xs sm:text-sm text-rose-100 mt-0.5">Layanan aduan khusus yang ditangani secara cepat, aman, dan 100% anonim.</p>
                </div>
            </div>

            <a href="{{ route('bullying.create') }}" 
               class="z-10 shrink-0 px-6 py-3 text-sm font-extrabold text-rose-700 bg-white hover:bg-rose-50 active:scale-95 rounded-2xl shadow-lg transition-all duration-200 flex items-center gap-2">
                <span>Lapor Sekarang (Anonim)</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div> -->

        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="p-7 bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-indigo-300 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 002-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Email Resmi</h3>
                    <p class="text-base font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors break-all">
                        sekolah@example.sch.id
                    </p>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Diproses pada hari & jam kerja efektif oleh tim humas sekolah.
                    </p>
                </div>
                <a href="mailto:sekolah@example.sch.id" 
                   class="mt-8 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-indigo-600 bg-indigo-50/80 hover:bg-indigo-600 hover:text-white rounded-xl transition-all duration-200">
                    <span>Kirim Email</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <div class="p-7 bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-emerald-300 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Telepon / Call Center</h3>
                    <p class="text-base font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors">
                        (0711) 123456
                    </p>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Senin - Jumat | 07.00 - 15.00 WIB
                    </p>
                </div>
                <a href="tel:0711123456" 
                   class="mt-8 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-emerald-600 bg-emerald-50/80 hover:bg-emerald-600 hover:text-white rounded-xl transition-all duration-200">
                    <span>Hubungi Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>

            <div class="p-7 bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-violet-300 transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-violet-600 group-hover:text-white transition-all duration-300 shadow-xs">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Alamat Utama</h3>
                    <p class="text-base font-extrabold text-slate-900 group-hover:text-violet-600 transition-colors">
                        Jl. Pendidikan No. 1, Palembang
                    </p>
                    <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                        Sumatera Selatan, Kode Pos 30123
                    </p>
                </div>
                <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" 
                   class="mt-8 inline-flex items-center justify-center gap-2 px-4 py-2.5 text-xs font-bold text-violet-600 bg-violet-50/80 hover:bg-violet-600 hover:text-white rounded-xl transition-all duration-200">
                    <span>Lihat di Maps</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            </div>

        </div>

        <!-- <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 pt-4">
            
            <div class="lg:col-span-7 bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Tinggalkan Pesan</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Punya pertanyaan umum? Isi formulir di bawah ini dan kami akan membalas pesan Anda.</p>
                </div>

                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" placeholder="Masukkan nama Anda" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all outline-none bg-slate-50/50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email / No. HP</label>
                            <input type="text" placeholder="Kontak yang dapat dihubungi" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all outline-none bg-slate-50/50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Subjek Pesan</label>
                        <input type="text" placeholder="Topik atau judul pertanyaan" class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all outline-none bg-slate-50/50">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Isi Pesan</label>
                        <textarea rows="4" placeholder="Tuliskan pertanyaan atau pesan Anda secara detail..." class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all outline-none bg-slate-50/50 resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-6 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] rounded-xl shadow-md shadow-indigo-500/20 transition-all">
                        Kirim Pesan Sekarang
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-6 flex flex-col justify-between">
                
                <div class="bg-indigo-950 p-8 rounded-3xl text-white space-y-6 shadow-xl relative overflow-hidden flex-1 flex flex-col justify-between">
                    <div class="absolute -right-8 -top-8 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    
                    <div class="space-y-4">
                        <span class="px-3 py-1 rounded-full bg-indigo-800/80 border border-indigo-700/50 text-[11px] font-bold text-indigo-300">
                            Pusat Bantuan
                        </span>
                        <h3 class="text-2xl font-black leading-tight">Butuh Jawaban Cepat?</h3>
                        <p class="text-xs sm:text-sm text-indigo-200/80 leading-relaxed">
                            Sebelum menghubungi kami, Anda dapat memeriksa halaman FAQ kami untuk menemukan jawaban atas pertanyaan umum terkait sistem pengaduan.
                        </p>
                    </div>

                    <div class="pt-6 border-t border-indigo-900/80">
                        <a href="{{ route('faq') }}" class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 text-xs font-bold text-slate-900 bg-white hover:bg-indigo-50 rounded-xl transition-all">
                            <span>Buka Halaman FAQ</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200/80 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 text-slate-700 flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Jam Layanan Kantor</h4>
                        <p class="text-sm font-extrabold text-slate-800 mt-0.5">Senin - Jumat (07:30 - 15:30 WIB)</p>
                    </div>
                </div>

            </div> -->

        </div>

    </div>

</x-layouts.public>