<x-layouts.public :title="'Lapor Bullying'">
    <div class="py-6 sm:py-10 max-w-2xl mx-auto px-4 sm:px-6">
        
        <!-- Header & Banner Anonim -->
        <div class="bg-gradient-to-r from-rose-500 to-red-600 rounded-2xl p-6 sm:p-8 text-white shadow-lg shadow-red-200 mb-6 relative overflow-hidden">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold text-white mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <span>100% Rahasia & Anonim</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Lapor Kasus Bullying</h1>
                <p class="text-rose-100 text-xs sm:text-sm mt-1 max-w-md">
                    Identitas Anda dijamin aman dan tidak akan dicatat. Suara Anda sangat berarti untuk menghentikan perundungan.
                </p>
            </div>
            <!-- Pattern Hiasan background -->
            <div class="absolute -right-6 -bottom-10 opacity-10 pointer-events-none">
                <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L1 21h22L12 2zm0 3.99L19.53 19H4.47L12 5.99zM11 11h2v4h-2zm0 6h2v2h-2z"/>
                </svg>
            </div>
        </div>

        <!-- Card Form Utama -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
            
            <!-- Alert Error Validasi -->
            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200/80 rounded-2xl text-rose-800 text-xs sm:text-sm">
                    <div class="flex items-center gap-2 font-bold mb-1.5 text-rose-900">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Mohon periksa kembali form pengisian:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-rose-700 pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('bullying.store') }}" enctype="multipart/form-data" class="space-y-5" x-data="{ photoPreview: null }">
                @csrf

                <!-- Judul Laporan -->
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Judul Laporan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Perundungan verbal di area koridor sekolah"
                           class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition placeholder:text-slate-400">
                </div>

                <!-- Deskripsi Laporan -->
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Deskripsi Kejadian <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="5" required
                              placeholder="Ceritakan detail kejadian (waktu, lokasi, kronologi kejadian)..."
                              class="w-full px-4 py-3 text-sm rounded-xl border border-slate-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition placeholder:text-slate-400 leading-relaxed">{{ old('description') }}</textarea>
                </div>

                <!-- Input File Foto Bukti (Dengan Box Upload Modern & Preview) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                        Foto Bukti Pendukung <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                    </label>
                    
                    <div class="relative border-2 border-dashed border-slate-200 rounded-2xl p-4 text-center hover:bg-slate-50/50 transition duration-200 group">
                        <input type="file" name="photo" id="photo" accept="image/*" class="absolute inset-0 opacity-0 w-full h-full cursor-pointer z-10"
                               x-on:change="
                                   const file = $event.target.files[0];
                                   if (file) {
                                       const reader = new FileReader();
                                       reader.onload = (e) => { photoPreview = e.target.result; };
                                       reader.readAsDataURL(file);
                                   }
                               ">
                        
                        <!-- Tampilan Default (Belum pilih foto) -->
                        <div x-show="!photoPreview" class="space-y-2 py-2">
                            <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 group-hover:bg-red-50 text-slate-500 group-hover:text-red-600 flex items-center justify-center transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="text-xs text-slate-600">
                                <span class="font-semibold text-red-600">Klik untuk mengunggah</span> atau seret gambar ke sini
                            </div>
                            <p class="text-[11px] text-slate-400">PNG, JPG, atau WEBP (Maksimal 2MB)</p>
                        </div>

                        <!-- Preview Foto yang Dipilih -->
                        <div x-show="photoPreview" style="display: none;" class="relative inline-block">
                            <img :src="photoPreview" class="max-h-48 rounded-xl border border-slate-200 object-cover shadow-sm">
                            <button type="button" @click.prevent="photoPreview = null; $refs.photoInput.value = ''" 
                                    class="absolute -top-2 -right-2 bg-rose-600 text-white rounded-full p-1 shadow hover:bg-rose-700 z-20">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3.5 px-4 bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold tracking-wide uppercase rounded-xl shadow-md shadow-red-200 transition duration-200 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        <span>Kirim Laporan Anonim</span>
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-layouts.public>