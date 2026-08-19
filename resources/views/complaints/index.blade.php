<x-app-layout>
    <div class="py-6 sm:py-8 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <!-- Header Utama (Hanya 1 Tombol di Kanan) -->
        <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">Daftar Pengaduan</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dan pantau status seluruh pengaduan yang telah diajukan.</p>
            </div>
            
            <a href="{{ route('pengaduan.create') }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Buat Pengaduan</span>
            </a>
        </div>

        <!-- Flash Alert -->
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" class="p-4 rounded-2xl bg-white border border-emerald-100 shadow-sm flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm font-medium text-slate-700">{{ session('success') }}</p>
                </div>
                <button @click="show = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold p-1">&times;</button>
            </div>
        @endif

        <!-- Card Table Container -->
        <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            <th class="px-5 py-3.5">Informasi Pengaduan</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                        @forelse ($complaints as $complaint)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-5 py-4 font-semibold text-slate-900 line-clamp-1">
                                    {{ $complaint->title }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200/60">
                                        {{ $complaint->category->name }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">
                                    {{ $complaint->created_at ? $complaint->created_at->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @php
                                        $statusClasses = match(strtolower($complaint->status)) {
                                            'selesai', 'resolved' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                            'proses', 'pending', 'in_progress' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                            'ditolak', 'rejected' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                            default => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $statusClasses }}">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 fill-current"></span>
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('pengaduan.show', $complaint) }}" 
                                       class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">
                                        <span>Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-2">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-800">Belum Ada Pengaduan</p>
                                        <p class="text-xs text-slate-500">Aspirasi atau laporan yang Anda ajukan akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (method_exists($complaints, 'hasPages') && $complaints->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>