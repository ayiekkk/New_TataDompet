<x-app-layout>

<h1 class="text-xl font-bold mb-4">Tabungan</h1>

{{-- Tambah Tabungan --}}
<form method="POST" action="{{ route('savings.store') }}" class="mb-4">
    @csrf
    <input type="text" name="name" placeholder="Nama Tabungan" class="border p-2">
    <input type="number" name="target" placeholder="Target" class="border p-2">
    <button class="bg-blue-500 text-white px-3 py-1">Tambah</button>
</form>

{{-- List Tabungan --}}
<div class="grid grid-cols-3 gap-4">

@foreach($savings as $s)
<div class="bg-white p-4 rounded shadow">

    <h2 class="font-bold">{{ $s->name }}</h2>

    <p class="text-sm">
        Rp {{ number_format($s->amount) }} /
        Rp {{ number_format($s->target) }}
    </p>

    {{-- Progress Bar --}}
    <div class="w-full bg-gray-200 h-3 rounded mt-2">
        <div class="bg-green-500 h-3 rounded"
            style="width: {{ $s->progress }}%">
        </div>
    </div>

    <a href="{{ route('savings.show', $s->id) }}"
        class="text-blue-500 text-sm mt-2 inline-block">
        Detail →
    </a>

    <p class="text-xs mt-1">{{ $s->progress }}%</p>

    {{-- Tambah saldo --}}
    <form method="POST" action="{{ route('savings.add', $s->id) }}" class="mt-2">
        @csrf
        <input type="number" name="amount" class="border p-1 w-1/2" placeholder="Tambah">
        <button class="bg-green-500 text-white px-2">+</button>
    </form>

    {{-- Hapus --}}
    <form method="POST" action="{{ route('savings.destroy', $s->id) }}" class="mt-2">
        @csrf @method('DELETE')
        <button class="bg-red-500 text-white px-2">Hapus</button>
    </form>

</div>
@endforeach

</div>

</x-app-layout>