{{-- resources/views/complaints/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Detail Pengaduan</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <div class="bg-white p-6 rounded-lg shadow-sm border space-y-4">
            <div>
                <p class="text-xs text-gray-400 uppercase">Judul</p>
                <p class="font-medium">{{ $complaint->title }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase">Kategori</p>
                <p>{{ $complaint->category->name }}</p>
            </div>

            <div>
                <p class="text-xs text-gray-400 uppercase">Deskripsi</p>
                <p class="text-gray-700">{{ $complaint->description }}</p>
            </div>

            @if ($complaint->photo)
                <div>
                    <p class="text-xs text-gray-400 uppercase mb-1">Foto</p>
                    <img src="{{ Storage::url($complaint->photo) }}" class="w-48 rounded-md border">
                </div>
            @endif

            <div>
                <p class="text-xs text-gray-400 uppercase">Status</p>
                <span class="px-2 py-1 rounded-full text-xs font-medium
                    bg-{{ $complaint->statusColor() }}-100 text-{{ $complaint->statusColor() }}-700">
                    {{ ucfirst($complaint->status) }}
                </span>
            </div>

            @if (in_array($complaint->status, ['selesai', 'ditolak']))
                <div class="p-4 bg-orange-50 border border-orange-200 rounded-md">
                    <p class="text-xs text-orange-500 uppercase mb-1">Catatan Admin</p>
                    <p class="text-orange-800 text-sm">{{ $complaint->admin_response }}</p>
                </div>
            @endif

            <div class="flex gap-3 pt-2">
                @if ($complaint->status === 'pending')
                    <a href="{{ route('pengaduan.edit', $complaint) }}" class="px-4 py-2 border rounded-md hover:bg-gray-50 text-sm">Edit</a>
                    <form method="POST" action="{{ route('pengaduan.destroy', $complaint) }}"
                          onsubmit="return confirm('Yakin hapus pengaduan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">Hapus</button>
                    </form>
                @endif
                <a href="{{ route('pengaduan.index') }}" class="px-4 py-2 border rounded-md hover:bg-gray-50 text-sm">Kembali</a>
            </div>
        </div>
    </div>
</x-app-layout>