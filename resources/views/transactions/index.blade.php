<x-app-layout>
    <div class="">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Transaksi</h1>
                <p class="text-slate-500 font-medium mt-1">Riwayat pemasukan & pengeluaran</p>
            </div>
            <a href="{{ route('transactions.create') }}"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-3 rounded-xl transition shadow-lg shadow-blue-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Transaksi
            </a>
        </div>

        <form method="GET"
            class="bg-white border border-slate-100 rounded-[2rem] p-6 mb-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 shadow-sm">

            <input type="text" name="search" placeholder="Cari catatan..."
                value="{{ request('search') }}"
                class="bg-slate-50 border-none text-slate-800 placeholder-slate-400 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 col-span-2 sm:col-span-1">

            <select name="type"
                class="bg-slate-50 border-none text-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Tipe</option>
                <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Pemasukan</option>
                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <select name="category_id"
                class="bg-slate-50 border-none text-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="start_date" value="{{ request('start_date') }}"
                class="bg-slate-50 border-none text-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">

            <input type="date" name="end_date" value="{{ request('end_date') }}"
                class="bg-slate-50 border-none text-slate-800 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500">

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('transactions.index') }}"
                    class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-bold py-3 rounded-xl transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="grid grid-cols-3 gap-6 mb-8">
            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Pemasukan</p>
                <p class="text-emerald-500 font-black text-2xl">Rp {{ number_format($income) }}</p>
            </div>
            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Pengeluaran</p>
                <p class="text-rose-500 font-black text-2xl">Rp {{ number_format($expense) }}</p>
            </div>
            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm shadow-blue-50">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-1">Saldo</p>
                <p class="text-blue-600 font-black text-2xl">Rp {{ number_format($balance) }}</p>
            </div>
        </div>

        <div class="space-y-3">
            @forelse ($transactions as $trx)
                <div class="bg-white border border-slate-50 hover:border-blue-100 rounded-[1.5rem] px-6 py-5 flex items-center justify-between transition-all hover:shadow-md shadow-sm">
                    <div class="flex items-center gap-5">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0
                            {{ $trx->type == 'income' ? 'bg-emerald-50 text-emerald-500' : 'bg-rose-50 text-rose-500' }}">
                            @if ($trx->type == 'income')
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" />
                                </svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-slate-800 font-bold text-base">{{ $trx->category->name ?? '-' }}</p>
                            <div class="flex items-center gap-3 mt-0.5">
                                <p class="text-slate-400 text-xs font-semibold">
                                    {{ \Carbon\Carbon::parse($trx->date)->format('d M Y') }}
                                </p>
                                @if ($trx->note)
                                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                    <p class="text-slate-400 text-xs truncate max-w-[200px] italic">{{ $trx->note }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <p class="font-black text-lg {{ $trx->type == 'income' ? 'text-emerald-500' : 'text-rose-500' }}">
                            {{ $trx->type == 'income' ? '+' : '-' }}Rp {{ number_format($trx->amount) }}
                        </p>
                        <div class="flex gap-2">
                            <a href="{{ route('transactions.edit', $trx->id) }}"
                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-400 hover:text-blue-600 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 transition-colors"
                                    onclick="return confirm('Hapus transaksi ini?')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-[2rem] border border-slate-100 py-20 text-center shadow-sm">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <p class="text-slate-400 font-bold">Belum ada transaksi</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>