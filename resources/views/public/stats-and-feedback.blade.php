<x-layouts.public :title="'Statistik & Kotak Saran'">
    <div class="py-6 sm:py-10 max-w-4xl mx-auto px-4 sm:px-6 space-y-8">

        <!-- Header -->
        <div class="text-center space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">Transparansi & Kotak Saran</h1>
            <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto">
                Pantau rekapitulasi penanganan laporan serta berikan ulasan dan saran untuk perbaikan layanan kami.
            </p>
        </div>

        <!-- 1. METRIC CARDS (Statistik Penanganan) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Total Laporan -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-slate-800">{{ $totalComplaints ?? 0 }}</div>
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Laporan</div>
                </div>
            </div>

            <!-- Laporan Diproses -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-slate-800">{{ $inProgressComplaints ?? 0 }}</div>
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Sedang Diproses</div>
                </div>
            </div>

            <!-- Laporan Selesai -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-slate-800">{{ $resolvedComplaints ?? 0 }}</div>
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Selesai Ditangani</div>
                </div>
            </div>
        </div>

        <!-- GRID DUA KOLOM: Form Kotak Saran + Ringkasan Rating -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- 2. FORM KOTAK SARAN & RATING (8 Kolom) -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Beri Saran & Penilaian</h2>
                    <p class="text-xs text-slate-500 mt-1">Bagaimana pengalaman Anda terhadap layanan pengaduan kami?</p>
                </div>

                @if(session('success'))
                    <div class="p-4 bg-emerald-50 border border-emerald-200/80 rounded-xl text-emerald-800 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('feedback.store') }}" method="POST" class="space-y-4" x-data="{ rating: 0, hoverRating: 0 }">
                    @csrf

                    <!-- Rating Bintang -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Penilaian Layanan</label>
                        <div class="flex items-center gap-2">
                            <template x-for="star in [1, 2, 3, 4, 5]">
                                <button type="button" 
                                        @click="rating = star" 
                                        @mouseenter="hoverRating = star" 
                                        @mouseleave="hoverRating = 0"
                                        class="p-1 focus:outline-none transition-transform active:scale-95">
                                    <svg class="w-8 h-8 transition duration-150" 
                                         :class="(hoverRating || rating) >= star ? 'text-amber-400 fill-amber-400' : 'text-slate-200 fill-slate-200'"
                                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385c.134.557-.491 1.012-.928.711L12 17.821l-4.857 2.818c-.437.254-1.011-.2-.877-.711l1.285-5.385a.563.563 0 00-.182-.557l-4.204-3.602c-.38-.325-.178-.948.32-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                                    </svg>
                                </button>
                            </template>
                            <input type="hidden" name="rating" :value="rating" required>
                        </div>
                    </div>

                    <!-- Input Nama (Opsional) -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Nama / Inisial <span class="text-slate-400 font-normal lowercase">(opsional)</span></label>
                        <input type="text" id="name" name="name" placeholder="Biarkan kosong jika ingin anonim"
                               class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition placeholder:text-slate-400">
                    </div>

                    <!-- Input Pesan Saran -->
                    <div>
                        <label for="comment" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Saran & Masukan <span class="text-rose-500">*</span></label>
                        <textarea id="comment" name="comment" rows="3" required placeholder="Tuliskan masukan untuk peningkatan layanan kami..."
                                  class="w-full px-4 py-2.5 text-sm rounded-xl border border-slate-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition placeholder:text-slate-400"></textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition shadow-sm">
                        Kirim Saran & Rating
                    </button>
                </form>
            </div>

            <!-- 3. RATARATA PENILAIAN PUBLIC (5 Kolom) -->
            <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 to-slate-800 rounded-2xl p-6 sm:p-8 text-white flex flex-col justify-between">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Kepuasan Pengguna</h3>
                    <div class="flex items-baseline gap-3">
                        <span class="text-5xl font-extrabold">{{ number_format($averageRating ?? 4.8, 1) }}</span>
                        <span class="text-sm text-slate-400">/ 5.0</span>
                    </div>
                    
                    <div class="flex items-center gap-1 my-3 text-amber-400">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-xs text-slate-300">Berdasarkan {{ $totalFeedbacks ?? 0 }} masukan dari pengguna.</p>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-700/80 text-xs text-slate-400 leading-relaxed">
                    Setiap saran yang dikirimkan akan ditinjau langsung oleh tim pengawas untuk meningkatkan keamanan dan respon sistem pengaduan.
                </div>
            </div>

        </div>

    </div>
</x-layouts.public>