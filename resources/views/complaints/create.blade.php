<x-app-layout>
    <div class="py-6 sm:py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Utama -->
        <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">Buat Pengaduan Baru</h1>
                <p class="text-xs text-slate-500 mt-0.5">Sampaikan keluhan atau aspirasi Anda secara rinci.</p>
            </div>
            
            <a href="{{ route('pengaduan.index') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Card Form Container -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            
            <!-- Global Error Banner -->
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm">
                    <div class="flex items-center gap-2 font-bold mb-1.5">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Terdapat kesalahan pada inputan Anda:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-rose-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Nama Pelapor (Readonly) -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nama Pelapor</label>
                    <input type="text" value="{{ auth()->user()->name }}" disabled
                           class="w-full text-sm sm:text-base rounded-xl border border-slate-200 bg-slate-100 text-slate-500 px-4 py-3 cursor-not-allowed">
                </div>

                <!-- Judul Pengaduan -->
                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Judul Pengaduan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required 
                           placeholder="Contoh: Lampu Jalan Rusak di Jl. Merdeka"
                           class="w-full text-sm sm:text-base rounded-xl border-2 border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 shadow-sm p-3.5 transition placeholder:text-slate-400 font-medium">
                    @error('title')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" name="category_id" required 
                            class="w-full text-sm sm:text-base rounded-xl border-2 border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 shadow-sm p-3.5 transition font-medium text-slate-700">
                        <option value="">-- Pilih Kategori Pengaduan --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Isi Pengaduan / Deskripsi -->
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Isi Pengaduan / Deskripsi <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="6" required 
                              placeholder="Jelaskan kronologi atau rincian masalah secara jelas di sini..."
                              class="w-full text-sm sm:text-base rounded-xl border-2 border-slate-200 bg-slate-50/70 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 shadow-sm p-3.5 transition placeholder:text-slate-400 font-medium leading-relaxed">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Upload Foto dengan Instant Preview -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Foto Bukti (Opsional)</label>
                    <div class="relative flex items-center justify-center w-full">
                        <label for="photo" class="relative flex flex-col items-center justify-center w-full min-h-[9rem] border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50/80 hover:bg-indigo-50/30 hover:border-indigo-400 shadow-sm transition overflow-hidden p-4 group">
                            
                            <!-- State 1: Belum Ada Gambar -->
                            <div id="upload-placeholder" class="flex flex-col items-center justify-center">
                                <svg class="w-8 h-8 mb-2 text-slate-400 group-hover:scale-110 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-xs sm:text-sm text-slate-600 font-medium"><span class="font-bold text-indigo-600">Klik untuk unggah</span> atau seret foto ke sini</p>
                                <p class="text-[11px] text-slate-400 mt-1">PNG, JPG, JPEG (Maks. 2MB)</p>
                            </div>

                            <!-- State 2: Preview Gambar Ditolak/Dipilih (Awalnya Hidden) -->
                            <div id="image-preview-container" class="hidden flex-col items-center justify-center w-full">
                                <img id="image-preview" src="#" alt="Preview Foto" class="max-h-48 rounded-xl object-contain shadow-sm border border-slate-200 mb-2">
                                <span id="file-name" class="text-xs font-semibold text-slate-700 truncate max-w-xs"></span>
                                <span class="text-[11px] text-indigo-600 font-bold mt-1">Klik untuk mengganti foto</span>
                            </div>

                            <input id="photo" type="file" name="photo" accept="image/*" class="hidden" onchange="previewImage(event)" />
                        </label>
                    </div>
                    @error('photo')
                        <p class="mt-1.5 text-xs text-rose-500 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('pengaduan.index') }}" 
                       class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md shadow-indigo-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Simpan Pengaduan</span>
                    </button>
                </div>

            </form>
        </div>

    </div>

    <!-- Script Preview Gambar -->
    <script>
        function previewImage(event) {
            const input = event.target;
            const placeholder = document.getElementById('upload-placeholder');
            const previewContainer = document.getElementById('image-preview-container');
            const previewImage = document.getElementById('image-preview');
            const fileName = document.getElementById('file-name');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    fileName.textContent = input.files[0].name;
                    
                    placeholder.classList.add('hidden');
                    previewContainer.classList.remove('hidden');
                    previewContainer.classList.add('flex');
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>