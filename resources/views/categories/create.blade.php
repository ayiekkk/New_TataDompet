<x-app-layout>
<div class="p-6">

<form method="POST" action="{{ route('categories.store') }}">
    @csrf

    <input type="text" name="name"
        class="border p-2 w-full mb-3"
        placeholder="Nama kategori">

    <select name="type" class="border p-2 w-full mb-3">
        <option value="expense">Pengeluaran</option>
        <option value="income">Pemasukan</option>
    </select>

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Simpan
    </button>
</form>

</div>
</x-app-layout>