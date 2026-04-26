<x-app-layout>
    <div class="">
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tabungan</h1>
            <p class="text-slate-500 font-medium mt-1">Pantau dan capai target impianmu</p>
        </div>

        <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 mb-10 shadow-sm">
            <h2 class="text-slate-800 text-lg font-bold mb-6 flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                Tambah Tabungan Baru
            </h2>
            <form method="POST" action="{{ route('savings.store') }}"
                class="grid grid-cols-1 md:grid-cols-12 gap-4">
                @csrf
                <div class="md:col-span-5">
                    <input type="text" name="name" placeholder="Nama tabungan (Misal: Liburan ke Bali)" required
                        class="w-full bg-slate-50 border-none text-slate-700 placeholder-slate-300 rounded-[1.2rem] px-5 py-4 font-bold focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div class="md:col-span-4">
                    <input type="number" name="target" placeholder="Target (Rp)" required
                        class="w-full bg-slate-50 border-none text-slate-700 placeholder-slate-300 rounded-[1.2rem] px-5 py-4 font-bold focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div class="md:col-span-3">
                    <button type="submit"
                        class="w-full h-full bg-blue-600 hover:bg-blue-700 text-white font-black rounded-[1.2rem] py-4 transition shadow-lg shadow-blue-100 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($savings as $s)
                <div class="bg-white border border-slate-50 rounded-[2.5rem] p-6 flex flex-col gap-5 hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-300 group">

                    <div class="flex items-start justify-between">
                        <div>
                            <h2 class="text-slate-900 font-black text-xl group-hover:text-blue-600 transition-colors">{{ $s->name }}</h2>
                            <p class="text-slate-400 font-bold text-sm mt-1">
                                <span class="text-blue-600">Rp {{ number_format($s->amount) }}</span>
                                <span class="text-slate-300 mx-1">/</span>
                                Rp {{ number_format($s->target) }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end">
                            <span class="text-blue-600 font-black text-lg bg-blue-50 px-3 py-1 rounded-2xl">
                                {{ $s->progress }}%
                            </span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="w-full bg-slate-100 h-4 rounded-full overflow-hidden p-1">
                            <div class="h-2 rounded-full transition-all duration-1000 ease-out
                                {{ $s->progress >= 100 ? 'bg-emerald-500 shadow-[0_0_12px_rgba(16,185,129,0.4)]' : 'bg-gradient-to-r from-blue-600 to-blue-400 shadow-[0_0_12px_rgba(37,99,235,0.2)]' }}"
                                style="width: {{ min($s->progress, 100) }}%">
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('savings.add', $s->id) }}"
                        class="flex gap-2">
                        @csrf
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-300 text-xs font-bold font-sans">Rp</span>
                            <input type="number" name="amount" placeholder="Isi celengan" required
                                class="w-full bg-slate-50 border-none text-slate-700 placeholder-slate-300 rounded-[1rem] pl-8 pr-3 py-3 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition">
                        </div>
                        <button type="submit"
                            class="bg-emerald-500 hover:bg-emerald-600 text-white font-black px-5 rounded-[1rem] transition shadow-lg shadow-emerald-100">
                            Tabung!
                        </button>
                    </form>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-50">
                        <a href="{{ route('savings.show', $s->id) }}"
                            class="text-slate-400 hover:text-blue-600 text-xs font-bold uppercase tracking-widest transition flex items-center gap-1">
                            Detail Progress
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        
                        <form method="POST" action="{{ route('savings.destroy', $s->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-rose-300 hover:text-rose-600 transition-colors p-2"
                                onclick="return confirm('Hapus tabungan ini?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-white rounded-[3rem] border border-slate-100 py-24 text-center">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-slate-900 font-black text-xl">Mulai Menabung!</h3>
                    <p class="text-slate-400 font-medium">Buat target tabungan pertamamu di atas.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>