<x-app-layout>
<div class="p-6">

<a href="{{ route('transactions.create') }}"
    class="bg-blue-600 text-white px-4 py-2 rounded">
    Tambah Transaksi
</a>

<!-- FILTER -->
<form method="GET" class="mt-4 mb-4 flex gap-2 flex-wrap">

    <input type="text" name="search"
        placeholder="Cari catatan..."
        value="{{ request('search') }}"
        class="border p-2 rounded">

    <select name="type" class="border p-2 rounded">
        <option value="">Semua</option>
        <option value="income" {{ request('type')=='income'?'selected':'' }}>Income</option>
        <option value="expense" {{ request('type')=='expense'?'selected':'' }}>Expense</option>
    </select>

    <select name="category_id" class="border p-2 rounded">
        <option value="">Kategori</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>

    <input type="date" name="start_date" value="{{ request('start_date') }}" class="border p-2 rounded">
    <input type="date" name="end_date" value="{{ request('end_date') }}" class="border p-2 rounded">

    <button class="bg-blue-500 text-white px-3 rounded">Filter</button>

    <a href="{{ route('transactions.index') }}" class="bg-gray-400 text-white px-3 rounded">Reset</a>

</form>

<!-- SUMMARY -->
<div class="grid grid-cols-3 gap-4 mb-4">

    <div class="bg-green-100 p-3 rounded">
        <p>Income</p>
        <h2>Rp {{ number_format($income) }}</h2>
    </div>

    <div class="bg-red-100 p-3 rounded">
        <p>Expense</p>
        <h2>Rp {{ number_format($expense) }}</h2>
    </div>

    <div class="bg-blue-100 p-3 rounded">
        <p>Saldo</p>
        <h2>Rp {{ number_format($balance) }}</h2>
    </div>

</div>

<!-- LIST -->
@foreach($transactions as $trx)
<div class="p-3 bg-white mt-3 rounded shadow flex justify-between">

    <div>
        <p class="font-bold">{{ $trx->category->name ?? '-' }}</p>

        <p class="{{ $trx->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
            Rp {{ number_format($trx->amount) }}
        </p>

        <p class="text-sm text-gray-500">
            {{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}
        </p>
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

<!-- PAGINATION -->
<div class="mt-4">
    {{ $transactions->links() }}
</div>

</div>
</x-app-layout>