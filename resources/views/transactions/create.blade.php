<x-app-layout>
    <div class=">
        <div class="max-w-xl w-full">
            <div class="flex items-center gap-5 mb-8">
                <a href="{{ route('transactions.index') }}"
                    class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-blue-600 hover:border-blue-100 transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tambah Transaksi</h1>
                    <p class="text-slate-500 font-medium">Catat pengeluaran atau pemasukan baru</p>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm">
                <form method="POST" action="{{ route('transactions.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Nominal (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400 text-lg">Rp</span>
                            <input type="number" name="amount" placeholder="0" required
                                class="w-full bg-slate-50 border-none text-blue-600 placeholder-slate-300 rounded-[1.2rem] pl-12 pr-4 py-4 text-xl font-black focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Tipe</label>
                            <select name="type"
                                class="w-full bg-slate-50 border-none text-slate-700 font-bold rounded-[1.2rem] px-4 py-4 focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                                <option value="expense">📉 Pengeluaran</option>
                                <option value="income">📈 Pemasukan</option>
                            </select>
                        </div>

                        <div>
                            <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Tanggal</label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                class="w-full bg-slate-50 border-none text-slate-700 font-bold rounded-[1.2rem] px-4 py-4 focus:ring-2 focus:ring-blue-500 transition">
                        </div>
                    </div>

                    <div>
                        <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Kategori</label>
                        <select name="category_id"
                            class="w-full bg-slate-50 border-none text-slate-700 font-bold rounded-[1.2rem] px-4 py-4 focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2 block ml-1">Catatan</label>
                        <textarea name="note" rows="3" placeholder="Tambahkan keterangan singkat..."
                            class="w-full bg-slate-50 border-none text-slate-700 font-medium placeholder-slate-400 rounded-[1.2rem] px-4 py-4 focus:ring-2 focus:ring-blue-500 transition resize-none"></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button type="submit"
                            class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-black py-5 rounded-[1.5rem] transition shadow-lg shadow-blue-100 flex items-center justify-center gap-2">
                            <span>Simpan Transaksi</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                        <a href="{{ route('transactions.index') }}"
                            class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-5 rounded-[1.5rem] transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>