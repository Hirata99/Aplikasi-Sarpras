{{-- resources/views/complaints/create.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Buat Pengaduan</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <div class="bg-white p-6 rounded-lg shadow-sm border">
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Nama Pelapor</label>
                    <input type="text" value="{{ auth()->user()->name }}" disabled
                           class="w-full rounded-md border-gray-300 bg-gray-100">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Judul Pengaduan</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Isi Pengaduan / Deskripsi</label>
                    <textarea name="description" rows="5" required
                              class="w-full rounded-md border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Foto (opsional)</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-sm">
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Simpan Pengaduan
                    </button>
                    <a href="{{ route('pengaduan.index') }}" class="px-4 py-2 border rounded-md hover:bg-gray-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>