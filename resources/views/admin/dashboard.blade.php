<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 tracking-tight">Dashboard Admin</h2>
                <p class="text-sm text-slate-500 mt-0.5">Kelola dan pantau seluruh laporan masuk secara real-time.</p>
            </div>
            
            <!-- Quick Action / Date Badge -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 rounded-lg text-xs font-semibold text-slate-600 self-start md:self-auto">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Alert Success -->
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200/80 rounded-xl flex items-center justify-between text-emerald-800 text-sm shadow-xs">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold text-lg">&times;</button>
            </div>
        @endif

        <!-- STATS SUMMARY CARDS (Mengisi Kekosongan Admin Layout) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Laporan -->
            <div class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengaduan</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $complaints->total() ?? count($complaints) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>

            <!-- Status Pending -->
            <div class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-amber-600">Pending</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">
                        {{ $complaints->where('status', 'pending')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>

            <!-- Status Proses -->
            <div class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-600">Dalam Proses</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">
                        {{ $complaints->where('status', 'proses')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
            </div>

            <!-- Status Selesai -->
            <div class="p-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Selesai</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-1">
                        {{ $complaints->where('status', 'selesai')->count() }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>

        <!-- FILTER & DATA TABLE SECTION -->
        <div class="bg-white border border-slate-200/80 shadow-xs rounded-2xl overflow-hidden">
            
            <!-- Toolbar & Filter Header -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Daftar Pengaduan Masuk</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Filter berdasarkan status laporan</p>
                </div>

                <form method="GET" class="flex items-center gap-3">
                    <div class="relative">
                        <select name="status" onchange="this.form.submit()" 
                                class="pl-3 pr-8 py-2 text-xs font-medium bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all cursor-pointer">
                            <option value="">Semua Status</option>
                            @foreach (['pending', 'proses', 'selesai', 'ditolak'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100/70 text-slate-600 uppercase text-[11px] font-bold tracking-wider border-b border-slate-200/60">
                        <tr>
                            <th class="px-6 py-4">Pelapor</th>
                            <th class="px-6 py-4">Judul Pengaduan</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @forelse ($complaints as $complaint)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <!-- Pelapor -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 font-bold text-xs flex items-center justify-center border border-slate-200">
                                            {{ strtoupper(substr($complaint->user->name ?? 'A', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-900">{{ $complaint->user->name ?? 'Anonim' }}</div>
                                            <div class="text-[11px] text-slate-400 font-normal">
                                                {{ $complaint->created_at ? $complaint->created_at->diffForHumans() : '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Judul -->
                                <td class="px-6 py-4">
                                    <span class="line-clamp-1 font-semibold text-slate-800" title="{{ $complaint->title }}">
                                        {{ $complaint->title }}
                                    </span>
                                </td>

                                <!-- Kategori -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $complaint->category->name ?? 'Umum' }}
                                    </span>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                            'proses'  => 'bg-sky-50 text-sky-700 border-sky-200/80',
                                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                        ];
                                        $currentClass = $statusClasses[$complaint->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
                                    @endphp

                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $currentClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full mr-1.5 
                                            {{ $complaint->status === 'pending' ? 'bg-amber-500' : '' }}
                                            {{ $complaint->status === 'proses' ? 'bg-sky-500' : '' }}
                                            {{ $complaint->status === 'selesai' ? 'bg-emerald-500' : '' }}
                                            {{ $complaint->status === 'ditolak' ? 'bg-rose-500' : '' }}">
                                        </span>
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('admin.pengaduan.show', $complaint) }}" 
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors">
                                        <span>Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-600">Belum ada pengaduan ditemukan</p>
                                        <p class="text-xs text-slate-400">Coba ubah filter status atau tunggu laporan baru dari siswa.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Container -->
            @if($complaints->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    <x-pagination :paginator="$complaints" />
                </div>
            @endif

        </div>
    </div>
</x-app-layout>