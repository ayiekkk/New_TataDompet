<x-app-layout>
    <h1 class="text-xl font-bold">{{ $saving->name }}</h1>
    @foreach ($histories as $h)
        <div class="flex justify-between items-center border-b py-2">

            <div>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($h->date)->format('d M Y') }}
                </p>
                <p class="text-green-600 font-semibold">
                    Rp {{ number_format($h->amount) }}
                </p>
            </div>

            <div class="flex gap-2">

                <!-- EDIT -->
                <form action="{{ route('saving-history.update', $h->id) }}" method="POST" class="flex gap-1">
                    @csrf
                    @method('PUT')

                    <input type="number" name="amount" value="{{ $h->amount }}"
                        class="border px-2 py-1 w-24 text-sm rounded">

                    <button class="bg-yellow-400 text-white px-2 rounded text-sm">
                        ✔
                    </button>
                </form>

                <!-- DELETE -->
                <form action="{{ route('saving-history.delete', $h->id) }}" method="POST"
                    onsubmit="return confirm('Hapus histori?')">
                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 text-white px-2 rounded text-sm">
                        ✕
                    </button>
                </form>

            </div>

        </div>
    @endforeach
</x-app-layout>
