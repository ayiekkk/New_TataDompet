<x-app-layout>
<div class="p-6">

<form method="POST" action="{{ route('transactions.store') }}">
    @csrf

    <input type="number" name="amount" placeholder="Nominal"
        class="border p-2 w-full mb-3">

    <select name="type" class="border p-2 w-full mb-3">
        <option value="expense">Pengeluaran</option>
        <option value="income">Pemasukan</option>
    </select>

    <select name="category_id" class="border p-2 w-full mb-3">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <input type="date" name="date" class="border p-2 w-full mb-3">

    <textarea name="note" class="border p-2 w-full mb-3" placeholder="Catatan"></textarea>

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

</div>
</x-app-layout>