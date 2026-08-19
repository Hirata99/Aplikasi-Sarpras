<x-app-layout>
    <div class="py-6 sm:py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Utama (Dengan Tombol Kembali) -->
        <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">Detail Pengaduan</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pantau rincian serta tindak lanjut pengaduan Anda.</p>
            </div>
            
            <a href="{{ route('pengaduan.index') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Card Container Utama -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
            
            <!-- Badges & Metadata -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <!-- Category Badge -->
                    <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200/80">
                        {{ $complaint->category->name }}
                    </span>
                    
                    <!-- Date Badge -->
                    <span class="text-xs text-slate-400 font-medium">
                        • {{ $complaint->created_at ? $complaint->created_at->translatedFormat('d F Y, H:i') : '-' }}
                    </span>
                </div>

                <!-- Status Badge -->
                @php
                    $statusClasses = match(strtolower($complaint->status)) {
                        'selesai', 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                        'proses', 'pending', 'in_progress' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                        'ditolak', 'rejected' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                        default => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
                    };
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusClasses }}">
                    <span class="w-1.5 h-1.5 rounded-full mr-2 fill-current"></span>
                    Status: {{ ucfirst($complaint->status) }}
                </span>
            </div>

            <!-- Judul Pengaduan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Judul Pengaduan</label>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-800 leading-snug">
                    {{ $complaint->title }}
                </h2>
            </div>

            <!-- Deskripsi Pengaduan -->
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi / Isi Laporan</label>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-slate-700 text-sm leading-relaxed whitespace-pre-line font-normal">
                    {{ $complaint->description }}
                </div>
            </div>

            <!-- Foto Bukti Pengaduan (User) -->
            @if ($complaint->photo)
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Foto Lampiran Pelapor</label>
                    <a href="{{ Storage::url($complaint->photo) }}" target="_blank" class="inline-block group relative rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <img src="{{ Storage::url($complaint->photo) }}" alt="Foto Pelapor" class="max-h-64 object-cover rounded-2xl transition duration-300 group-hover:scale-105">
                        <div class="absolute inset-0 bg-slate-900/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold">
                            Klik untuk memperbesar
                        </div>
                    </a>
                </div>
            @endif

            <!-- Tanggapan & Gambar dari Admin -->
            @if (in_array(strtolower($complaint->status), ['selesai', 'ditolak', 'proses', 'resolved', 'rejected']))
                <div class="mt-8 p-5 sm:p-6 bg-indigo-50/50 border-2 border-indigo-100 rounded-2xl space-y-4">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 01-2-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-indigo-900 uppercase tracking-wider">Tanggapan Admin</h3>
                    </div>

                    <!-- Teks Tanggapan Admin -->
                    <div class="text-xs sm:text-sm text-indigo-950 leading-relaxed font-medium">
                        {{ $complaint->admin_response ?? 'Belum ada catatan tertulis dari admin.' }}
                    </div>

                    <!-- Gambar Bukti/Tanggapan Admin (Menampilkan field response_photo / admin_photo) -->
                    @php
                        $adminPhoto = $complaint->response_photo ?? $complaint->admin_photo ?? null;
                    @endphp
                    
                    @if ($adminPhoto)
                        <div class="pt-2">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-indigo-700/70 mb-2">Foto Bukti Penanganan Admin</label>
                            <a href="{{ Storage::url($adminPhoto) }}" target="_blank" class="inline-block group relative rounded-xl overflow-hidden border border-indigo-200 shadow-sm">
                                <img src="{{ Storage::url($adminPhoto) }}" alt="Foto Tanggapan Admin" class="max-h-60 object-cover rounded-xl transition duration-300 group-hover:scale-105">
                                <div class="absolute inset-0 bg-indigo-950/20 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold">
                                    Klik untuk memperbesar
                                </div>
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Tombol Aksi (Edit, Hapus, Kembali) -->
            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <a href="{{ route('pengaduan.index') }}" 
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Kembali
                </a>

                @if ($complaint->status === 'pending')
                    <div class="flex items-center gap-2">
                        <a href="{{ route('pengaduan.edit', $complaint) }}" 
                           class="px-4 py-2.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold rounded-xl transition">
                            Edit Pengaduan
                        </a>

                        <form method="POST" action="{{ route('pengaduan.destroy', $complaint) }}"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>