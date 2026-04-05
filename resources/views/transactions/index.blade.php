<x-app-layout>
<div class="p-6">

<a href="{{ route('transactions.create') }}"
    class="bg-blue-600 text-white px-4 py-2 rounded">
    Tambah Transaksi
</a>

@foreach($transactions as $trx)
<div class="p-3 bg-white mt-3 rounded shadow flex justify-between">

    <div>
        <p class="font-bold">{{ $trx->category->name }}</p>
        <p>{{ $trx->amount }}</p>
        <p class="text-sm text-gray-500">{{ $trx->date }}</p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('transactions.edit', $trx->id) }}">Edit</a>

        <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="text-red-600">Hapus</button>
        </form>
    </div>

</div>
@endforeach

</div>
</x-app-layout>