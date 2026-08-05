<x-layouts.public :title="'FAQ - Pertanyaan Umum'">

    <!-- CSS Custom untuk Smooth Height Animation -->
    <style>
        details[open] summary ~ * {
            animation: sweep 0.25s ease-in-out;
        }

        @keyframes sweep {
            0%    { opacity: 0; transform: translateY(-8px); }
            100%  { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- Page Header -->
    <div class="max-w-3xl mx-auto text-center space-y-3 mb-10">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100/80 text-xs font-semibold text-indigo-700 shadow-xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Pusat Bantuan</span>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
            Pertanyaan Yang Sering Diajukan
        </h1>
        <p class="text-sm sm:text-base text-slate-600">
            Temukan jawaban cepat mengenai prosedur pengaduan, privasi, dan alur tindak lanjut laporan di sekolah.
        </p>
    </div>

    <div class="max-w-4xl mx-auto space-y-8">

        <!-- Kategori 1: Alur & Prosedur Pengaduan -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-600 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                Alur & Prosedur Laporan
            </h2>

            <div class="space-y-3">
                <!-- FAQ Item 1 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-indigo-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-indigo-600">
                        <span>Bagaimana cara membuat pengaduan umum?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Anda dapat membuat akun terlebih dahulu atau langsung masuk ke sistem. Setelah login, pilih menu <strong>"Buat Pengaduan"</strong> pada dashboard, isi formulir laporan beserta detail lokasi dan lampiran foto (jika ada), lalu kirimkan.
                    </div>
                </details>

                <!-- FAQ Item 2 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-indigo-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-indigo-600">
                        <span>Berapa lama estimasi proses penanganan laporan?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Admin dan tim sekolah akan meninjau laporan Anda dalam kurun waktu <strong>1–3 hari kerja</strong>. Untuk tindak lanjut perbaikan atau penyelesaian kasus, waktunya bervariasi antara 3–5 hari kerja tergantung pada tingkat kompleksitas masalah.
                    </div>
                </details>

                <!-- FAQ Item 3 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-indigo-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-indigo-600">
                        <span>Bagaimana cara mengetahui perkembangan laporan saya?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-indigo-50 group-hover:text-indigo-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Status pengaduan dapat dipantau secara langsung di halaman dashboard akun Anda. Status akan diperbarui dari <em>Pending</em> (Menunggu), <em>Proses</em> (Diproses Admin), hingga <em>Selesai</em> dilengkapi catatan atau tanggapan resmi dari pihak sekolah.
                    </div>
                </details>
            </div>
        </div>

        <!-- Kategori 2: Privasi & Pelaporan Bullying -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-rose-600 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                Privasi & Kasus Bullying
            </h2>

            <div class="space-y-3">
                <!-- FAQ Item 4 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-rose-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-rose-600">
                        <span>Apakah saya bisa melapor tanpa harus login (Anonim)?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-rose-50 group-hover:text-rose-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        <strong>Bisa.</strong> Khusus kasus sensitif seperti perundungan (bullying) atau kejahatan tertentu, Anda dapat melapor tanpa registrasi/login melalui halaman <strong>"Lapor Bullying (Anonim)"</strong>. Identitas diri Anda tidak akan tersimpan di dalam sistem.
                    </div>
                </details>

                <!-- FAQ Item 5 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-rose-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-rose-600">
                        <span>Apakah data laporan saya aman dan dijamin kerahasiaannya?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-rose-50 group-hover:text-rose-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Sangat dijamin. Seluruh data laporan hanya dapat diakses oleh tim admin dan guru bimbingan konseling (BK) yang berwenang. Pihak sekolah berkomitmen melindungi keamanan pelapor dari ancaman atau diskriminasi.
                    </div>
                </details>
            </div>
        </div>

        <!-- Kategori 3: Akun & Teknis -->
        <div class="space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-600 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                Akun & Bantuan Teknis
            </h2>

            <div class="space-y-3">
                <!-- FAQ Item 6 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-emerald-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-emerald-600">
                        <span>Siapa saja yang boleh menggunakan layanan pengaduan ini?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-emerald-50 group-hover:text-emerald-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Layanan ini diperuntukkan bagi seluruh warga sekolah, meliputi <strong>siswa, guru, staf sekolah, hingga orang tua/wali murid</strong> yang ingin menyampaikan saran maupun keluhan demi kebaikan sekolah.
                    </div>
                </details>

                <!-- FAQ Item 7 -->
                <details class="group bg-white rounded-2xl border border-slate-200/80 shadow-xs transition-all duration-300 open:shadow-md open:border-emerald-200 overflow-hidden">
                    <summary class="flex items-center justify-between p-5 text-sm font-semibold text-slate-900 cursor-pointer list-none select-none transition-colors duration-200 hover:text-emerald-600">
                        <span>Bagaimana jika laporan saya ditolak oleh admin?</span>
                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-emerald-50 group-hover:text-emerald-600 flex items-center justify-center shrink-0 transition-transform duration-300 group-open:rotate-180">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="px-5 pb-5 text-sm text-slate-600 border-t border-slate-100/80 pt-3 leading-relaxed">
                        Laporan dapat ditolak jika mengandung informasi yang kurang jelas, bukti tidak mencukupi, atau mengandung unsur SARA/ujaran kebencian. Anda dapat membaca alasan penolakan di riwayat laporan dan mengirimkan pengaduan ulang dengan bukti yang lebih lengkap.
                    </div>
                </details>
            </div>
        </div>

    </div>

    <!-- Contact Support Card -->
    <div class="max-w-4xl mx-auto mt-12 p-6 bg-slate-50 rounded-2xl border border-slate-200/80 text-center space-y-3">
        <h3 class="text-base font-bold text-slate-900">Belum menemukan jawaban yang Anda cari?</h3>
        <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto">
            Tim dukungan kami siap membantu Anda. Jangan ragu untuk menghubungi kami langsung.
        </p>
        <div class="pt-1">
            <a href="{{ route('contact') }}" 
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl transition-all shadow-xs">
                <span>Hubungi Tim Support</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>

</x-layouts.public>