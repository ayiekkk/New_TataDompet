<x-app-layout>
    <div class="">
        <div class="">
            <div class="flex items-center gap-5 mb-8">
                <a href="{{ route('categories.index') }}"
                    class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-blue-600 hover:border-blue-100 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Kategori</h1>
                    <p class="text-slate-500 font-medium">Perbarui informasi kategori Anda</p>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm">
                <form method="POST" action="{{ route('categories.update', $category->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Nama Kategori</label>
                        <input type="text" name="name" value="{{ $category->name }}" required
                            class="w-full bg-slate-50 border-none text-slate-800 placeholder-slate-300 rounded-[1.2rem] px-5 py-4 text-lg font-bold focus:ring-2 focus:ring-blue-500 transition">
                    </div>

                    <div>
                        <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Tipe Transaksi</label>
                        <select name="type"
                            class="w-full bg-slate-50 border-none text-slate-700 font-bold rounded-[1.2rem] px-5 py-4 focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                            <option value="expense" {{ $category->type == 'expense' ? 'selected' : '' }}>📉 Pengeluaran</option>
                            <option value="income" {{ $category->type == 'income' ? 'selected' : '' }}>📈 Pemasukan</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button type="submit"
                            class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-[1.5rem] transition shadow-lg shadow-blue-100 flex items-center justify-center gap-2">
                            <span>Update Kategori</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <a href="{{ route('categories.index') }}"
                            class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-5 rounded-[1.5rem] transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>