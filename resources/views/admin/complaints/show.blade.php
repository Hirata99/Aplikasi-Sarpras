<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" 
                   class="p-2 bg-white rounded-xl border border-slate-200/80 text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition-all shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-slate-900 tracking-tight">Detail Pengaduan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tinjau informasi laporan dan perbarui status penanganan.</p>
                </div>
            </div>

            <!-- Dynamic Badge Status Current -->
            @php
                $statusClasses = [
                    'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'proses'  => 'bg-sky-50 text-sky-700 border-sky-200',
                    'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                ];
                $currentClass = $statusClasses[$complaint->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
            @endphp
            <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold border shadow-xs {{ $currentClass }}">
                <span class="w-2 h-2 rounded-full mr-2 
                    {{ $complaint->status === 'pending' ? 'bg-amber-500' : '' }}
                    {{ $complaint->status === 'proses' ? 'bg-sky-500' : '' }}
                    {{ $complaint->status === 'selesai' ? 'bg-emerald-500' : '' }}
                    {{ $complaint->status === 'ditolak' ? 'bg-rose-500' : '' }}">
                </span>
                Status: {{ ucfirst($complaint->status) }}
            </span>
        </div>
    </x-slot>

    <div class="py-10 max-w-3xl mx-auto px-4 sm:px-6">
        
        <!-- MAIN CARD -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-2xl shadow-slate-300/60 space-y-6">
            
            <!-- INFORMASI PELAPOR & METADATA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pelapor</p>
                    <p class="text-sm font-bold text-slate-800 mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        {{ $complaint->user->name ?? 'Anonim (Laporan Bullying)' }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kategori Pengaduan</p>
                    <p class="text-sm font-bold text-indigo-600 mt-1 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h10M7 15h10"></path></svg>
                        {{ $complaint->category->name ?? 'Umum' }}
                    </p>
                </div>
            </div>

            <!-- JUDUL & DESKRIPSI PELAPOR -->
            <div class="space-y-2">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Judul Pengaduan</p>
                <h3 class="text-xl font-extrabold text-slate-900 leading-snug">{{ $complaint->title }}</h3>
            </div>

            <div class="space-y-2">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Deskripsi Lengkap Pelapor</p>
                <div class="p-4 bg-slate-50/50 rounded-2xl border border-slate-200/60 text-slate-700 text-sm leading-relaxed whitespace-pre-line">
                    {{ $complaint->description }}
                </div>
            </div>

            <!-- FOTO BUKTI DARI USER -->
            @if ($complaint->photo)
                <div class="space-y-2 pt-2">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Foto Masalah / Kendala Dari Pelapor</p>
                    <div class="relative group inline-block">
                        <a href="{{ Storage::url($complaint->photo) }}" target="_blank">
                            <img src="{{ Storage::url($complaint->photo) }}" 
                                 alt="Foto Pengaduan User" 
                                 class="max-w-xs sm:max-w-sm rounded-2xl border border-slate-200 shadow-md shadow-slate-200 hover:shadow-lg transition-all duration-200 object-cover">
                        </a>
                    </div>
                </div>
            @endif

            <!-- ALERT ERROR VALIDASI -->
            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200/80 rounded-2xl text-rose-700 text-sm shadow-sm">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Terjadi Kesalahan:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-1 text-rose-600 pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM UPDATE STATUS & UPLOAD BUKTI PERBAIKAN -->
            <form method="POST" action="{{ route('admin.pengaduan.status', $complaint) }}" enctype="multipart/form-data" 
                  class="pt-6 border-t border-slate-200/80 space-y-5">
                @csrf
                @method('PATCH')

                <div class="bg-indigo-50/50 p-5 rounded-2xl border border-indigo-100 shadow-sm space-y-4">
                    <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        Tindak Lanjut Admin
                    </h4>

                    <!-- Select Status -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Pilih Status Baru</label>
                        <select name="status" id="status" required 
                                class="w-full text-sm font-semibold rounded-xl border-slate-300 bg-white shadow-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all cursor-pointer py-2.5">
                            @foreach (['pending', 'proses', 'selesai', 'ditolak'] as $status)
                                <option value="{{ $status }}" @selected(old('status', $complaint->status) === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Textarea Catatan -->
                    <div>
                        <label for="admin_response" class="block text-xs font-bold text-slate-700 mb-1">
                            Catatan / Tanggapan Admin
                            <span class="text-[11px] font-normal text-slate-500">(Wajib diisi jika Selesai / Ditolak)</span>
                        </label>
                        <textarea name="admin_response" id="admin_response" rows="4"
                                  placeholder="Contoh: Papan tulis rusak telah diganti dengan yang baru..."
                                  class="w-full text-sm rounded-xl border-slate-300 bg-white shadow-xs focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all placeholder:text-slate-400 p-3">{{ old('admin_response', $complaint->admin_response) }}</textarea>
                    </div>

                    <!-- Upload Foto Tanggapan / Bukti Perbaikan -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Unggah Foto Bukti Penanganan / Perbaikan (Opsional)
                        </label>
                        
                        <!-- Menampilkan Foto Lama Jika Ada -->
                        @php
                            $adminPhoto = $complaint->response_photo ?? $complaint->admin_photo ?? null;
                        @endphp
                        @if ($adminPhoto)
                            <div class="mb-3 p-3 bg-white rounded-xl border border-indigo-100">
                                <p class="text-[11px] font-semibold text-slate-500 mb-2">Foto Tanggapan Saat Ini:</p>
                                <a href="{{ Storage::url($adminPhoto) }}" target="_blank">
                                    <img src="{{ Storage::url($adminPhoto) }}" class="max-h-36 rounded-lg border object-cover">
                                </a>
                            </div>
                        @endif

                        <!-- Dropzone Upload Input -->
                        <div class="relative flex items-center justify-center w-full">
                            <label for="response_photo" class="relative flex flex-col items-center justify-center w-full min-h-[8rem] border-2 border-indigo-200 border-dashed rounded-xl cursor-pointer bg-white hover:bg-indigo-50/50 hover:border-indigo-400 transition overflow-hidden p-4 group">
                                
                                <!-- Placeholder Awal -->
                                <div id="admin-upload-placeholder" class="flex flex-col items-center justify-center text-center">
                                    <svg class="w-6 h-6 mb-1 text-indigo-500 group-hover:scale-110 transition duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="text-xs text-slate-600 font-medium"><span class="font-bold text-indigo-600">Klik untuk unggah foto hasil perbaikan</span></p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">PNG, JPG, JPEG (Maks. 2MB)</p>
                                </div>

                                <!-- Instant Preview Container -->
                                <div id="admin-preview-container" class="hidden flex-col items-center justify-center w-full">
                                    <img id="admin-preview-image" src="#" alt="Preview Foto Admin" class="max-h-40 rounded-lg object-contain border border-slate-200 mb-2">
                                    <span id="admin-file-name" class="text-xs font-semibold text-slate-700 truncate max-w-xs"></span>
                                    <span class="text-[10px] text-indigo-600 font-bold mt-1">Klik untuk mengganti foto</span>
                                </div>

                                <input id="response_photo" type="file" name="response_photo" accept="image/*" class="hidden" onchange="previewAdminImage(event)" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="inline-flex items-center text-xs font-bold text-slate-500 hover:text-slate-800 transition-colors">
                        ← Kembali ke daftar
                    </a>

                    <button type="submit" 
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/40 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- JavaScript Preview Foto Admin -->
    <script>
        function previewAdminImage(event) {
            const input = event.target;
            const placeholder = document.getElementById('admin-upload-placeholder');
            const previewContainer = document.getElementById('admin-preview-container');
            const previewImage = document.getElementById('admin-preview-image');
            const fileName = document.getElementById('admin-file-name');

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