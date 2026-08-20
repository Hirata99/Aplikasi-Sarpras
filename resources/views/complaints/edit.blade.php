<x-app-layout>
    <div class="py-6 sm:py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Utama -->
        <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">Edit Pengaduan</h1>
                <p class="text-xs text-slate-500 mt-0.5">Perbarui rincian informasi atau lampiran pengaduan Anda.</p>
            </div>
            
            <a href="{{ route('pengaduan.index') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-semibold rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Card Form Edit -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-7">
            <form id="edit-pengaduan-form" method="POST" action="{{ route('pengaduan.update', $complaint) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Judul Pengaduan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Pengaduan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $complaint->title) }}" required
                           placeholder="Tuliskan judul laporan..."
                           class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 font-medium transition-all placeholder:text-slate-400">
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="category_id" required 
                                class="w-full text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 font-medium transition-all pr-10">
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $complaint->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Area Tulis Deskripsi -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Isi Pengaduan / Deskripsi <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[11px] text-slate-400 font-medium">Dapat diperbesar dengan menarik pojok kanan bawah</span>
                    </div>
                    <textarea name="description" rows="7" required
                              placeholder="Tuliskan detail kronologi, lokasi, atau informasi pengaduan Anda secara lengkap di sini..."
                              class="w-full min-h-[160px] text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 p-3.5 text-slate-800 font-medium focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-500/20 transition-all placeholder:text-slate-400 leading-relaxed">{{ old('description', $complaint->description) }}</textarea>
                </div>

                <!-- Section Lampiran Foto -->
                <div class="pt-3 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                        Lampiran Foto
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                        <!-- Preview Foto Saat Ini -->
                        @if ($complaint->photo)
                            <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl space-y-1.5">
                                <p class="text-[10px] font-bold text-slate-500 uppercase">Foto Saat Ini</p>
                                <div class="relative group rounded-lg overflow-hidden border border-slate-200 bg-white">
                                    <img src="{{ Storage::url($complaint->photo) }}" alt="Foto Pengaduan" class="w-full h-32 object-cover">
                                </div>
                            </div>
                        @endif

                        <!-- Uploader Foto Baru -->
                        <div class="{{ $complaint->photo ? '' : 'sm:col-span-2' }}">
                            <div x-data="{ photoName: null, photoPreview: null }" class="space-y-1.5">
                                <span class="text-[10px] font-bold text-slate-500 uppercase block">
                                    {{ $complaint->photo ? 'Ganti Foto (Opsional)' : 'Unggah Foto (Opsional)' }}
                                </span>
                                
                                <input type="file" name="photo" id="photo" accept="image/*" class="hidden"
                                       x-ref="photo"
                                       x-on:change="
                                           photoName = $refs.photo.files[0].name;
                                           const reader = new FileReader();
                                           reader.onload = (e) => { photoPreview = e.target.result; };
                                           reader.readAsDataURL($refs.photo.files[0]);
                                       " />

                                <!-- Dropzone Box -->
                                <div x-on:click.prevent="$refs.photo.click()" 
                                     class="p-3.5 border border-dashed border-slate-300 hover:border-indigo-500 bg-slate-50 hover:bg-indigo-50/50 rounded-xl cursor-pointer text-center transition-all group">
                                    
                                    <template x-if="!photoPreview">
                                        <div class="space-y-1">
                                            <div class="w-8 h-8 mx-auto rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                            <p class="text-xs font-medium text-slate-700">Klik untuk memilih gambar</p>
                                            <p class="text-[10px] text-slate-400">PNG, JPG, JPEG hingga 2MB</p>
                                        </div>
                                    </template>

                                    <!-- Preview Gambar Baru -->
                                    <template x-if="photoPreview">
                                        <div class="space-y-1.5">
                                            <img :src="photoPreview" class="h-24 mx-auto rounded-lg object-cover border border-slate-200">
                                            <p x-text="photoName" class="text-xs font-medium text-slate-600 truncate max-w-xs mx-auto"></p>
                                            <span class="inline-block text-[10px] font-semibold text-indigo-600 underline">Ganti Gambar</span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <a href="{{ route('pengaduan.show', $complaint) }}" 
                       class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition select-none">
                        Batal
                    </a>
                    
                    <button type="button" 
                            onclick="confirmUpdate()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-semibold rounded-xl shadow-xs transition-all select-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>

            </form>
        </div>

    </div>

    <!-- CDN SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert Error Handler (Jika Ada Error Validasi Backend) -->
    @if ($errors->any())
        <script>
            let errorMessages = `{!! implode('<br>', $errors->all()) !!}`;
            
            Swal.fire({
                icon: 'error',
                title: 'Terdapat Kesalahan Input',
                html: errorMessages,
                confirmButtonColor: '#4f46e5',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl text-xs px-4 py-2 font-semibold'
                }
            });
        </script>
    @endif

    <!-- SweetAlert Konfirmasi Submit Form -->
    <script>
        function confirmUpdate() {
            const form = document.getElementById('edit-pengaduan-form');

            // Cek jika HTML5 validation lolos (field required diisi)
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            Swal.fire({
                title: 'Simpan Perubahan?',
                text: "Pastikan seluruh data yang Anda ubah sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl text-xs px-4 py-2 font-semibold',
                    cancelButton: 'rounded-xl text-xs px-4 py-2 font-semibold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>
</x-app-layout>