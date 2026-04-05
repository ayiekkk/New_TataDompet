<x-app-layout>
<div class="p-6">

<form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
    @csrf
    @method('PUT')

    <!-- Amount -->
    <input type="number" name="amount"
        value="{{ $transaction->amount }}"
        class="border p-2 w-full mb-3"
        placeholder="Nominal">

    <!-- Type -->
    <select name="type" class="border p-2 w-full mb-3">
        <option value="expense" {{ $transaction->type == 'expense' ? 'selected' : '' }}>
            Pengeluaran
        </option>
        <option value="income" {{ $transaction->type == 'income' ? 'selected' : '' }}>
            Pemasukan
        </option>
    </select>

    <!-- Category -->
    <select name="category_id" class="border p-2 w-full mb-3">
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ $transaction->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <!-- Date -->
    <input type="date" name="date"
        value="{{ $transaction->date }}"
        class="border p-2 w-full mb-3">

    <!-- Note -->
    <textarea name="note"
        class="border p-2 w-full mb-3"
        placeholder="Catatan">{{ $transaction->note }}</textarea>

    <button class="bg-yellow-500 text-white px-4 py-2 rounded">
        Update
    </button>

</form>

</div>
</x-app-layout>