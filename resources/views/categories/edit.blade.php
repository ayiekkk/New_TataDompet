<x-app-layout>
<div class="p-6">

<form method="POST" action="{{ route('categories.update', $category->id) }}">
    @csrf
    @method('PUT')

    <input type="text" name="name"
        value="{{ $category->name }}"
        class="border p-2 w-full mb-3">

    <select name="type" class="border p-2 w-full mb-3">
        <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>
            Pengeluaran
        </option>
        <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>
            Pemasukan
        </option>
    </select>

    <button class="bg-yellow-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

</div>
</x-app-layout>