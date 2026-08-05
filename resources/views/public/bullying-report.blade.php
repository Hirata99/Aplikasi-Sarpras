<x-layouts.public :title="'Lapor Bullying'">
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-sm border">
        <h1 class="text-xl font-bold mb-1 text-red-600">Lapor Kasus Bullying</h1>
        <p class="text-sm text-gray-500 mb-6">Laporan ini bersifat anonim, identitas Anda tidak akan dicatat.</p>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('bullying.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Judul Laporan</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full rounded-md border-gray-300 focus:ring-red-500 focus:border-red-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Isi Laporan</label>
                <textarea name="description" rows="5" required
                          class="w-full rounded-md border-gray-300 focus:ring-red-500 focus:border-red-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Foto Bukti (opsional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm">
            </div>

            <button type="submit" class="w-full py-2.5 bg-red-600 text-white rounded-md hover:bg-red-700">
                Kirim Laporan Anonim
            </button>
        </form>
    </div>
</x-layouts.public>