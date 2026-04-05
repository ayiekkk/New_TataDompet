<x-app-layout>
    <div class="p-6">

        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Kategori
        </a>

        <div class="mt-4">
            @foreach ($categories as $category)
                <div class="flex justify-between items-center p-3 bg-white mb-2 rounded shadow">

                    <div>
                        <p class="font-bold">{{ $category->name }}</p>
                        <p class="text-sm text-gray-500">{{ $category->type }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-600">Edit</a>

                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
