<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard — Halo, {{ auth()->user()->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4 space-y-8">

        @if (session('success'))
            <div class="p-3 bg-green-100 text-green-800 rounded-md text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Ringkasan Status --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                <p class="text-2xl font-bold text-gray-800">{{ $summary['total'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Total</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ $summary['pending'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Pending</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                <p class="text-2xl font-bold text-blue-600">{{ $summary['proses'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Proses</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                <p class="text-2xl font-bold text-green-600">{{ $summary['selesai'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Selesai</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm border text-center">
                <p class="text-2xl font-bold text-red-600">{{ $summary['ditolak'] }}</p>
                <p class="text-xs text-gray-500 mt-1">Ditolak</p>
            </div>
        </div>

        {{-- Menu Cepat --}}
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('pengaduan.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                + Buat Pengaduan
            </a>
            <a href="{{ route('pengaduan.index') }}"
               class="px-4 py-2 border rounded-md hover:bg-gray-50 text-sm">
                Lihat Semua Pengaduan
            </a>
        </div>

        {{-- Pengaduan Terbaru --}}
        <div>
            <h3 class="font-semibold text-gray-800 mb-3">Pengaduan Terbaru</h3>

            <div class="bg-white shadow-sm border rounded-lg overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($recent as $complaint)
                            <tr>
                                <td class="px-4 py-3">{{ $complaint->title }}</td>
                                <td class="px-4 py-3">{{ $complaint->category->name }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        bg-{{ $complaint->statusColor() }}-100 text-{{ $complaint->statusColor() }}-700">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('pengaduan.show', $complaint) }}" class="text-indigo-600 hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                    Belum ada pengaduan. <a href="{{ route('pengaduan.create') }}" class="text-indigo-600 hover:underline">Buat sekarang</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>