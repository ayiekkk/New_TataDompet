{{-- savings/show.blade.php --}}
<x-app-layout>
    <div class="">
        <div class="flex items-center gap-5 mb-8">
            <a href="{{ route('savings.index') }}"
                class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-blue-600 hover:border-blue-100 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $saving->name }}</h1>
                <p class="text-slate-500 font-medium">Detail progress dan riwayat menabung</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm">
                    <div class="text-center mb-6">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-blue-50 text-blue-600 mb-4 ring-8 ring-blue-50/50">
                            <span class="text-2xl font-black">{{ $saving->progress }}%</span>
                        </div>
                        <h3 class="text-slate-400 text-xs font-bold uppercase tracking-[0.2em]">Total Terkumpul</h3>
                        <p class="text-3xl font-black text-slate-900 mt-1">Rp {{ number_format($saving->amount) }}</p>
                    </div>

                    <div class="space-y-4 border-t border-slate-50 pt-6">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 font-medium text-sm">Target</span>
                            <span class="text-slate-700 font-bold">Rp {{ number_format($saving->target) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-400 font-medium text-sm">Kekurangan</span>
                            <span class="text-rose-500 font-bold">Rp {{ number_format(max(0, $saving->target - $saving->amount)) }}</span>
                        </div>
                        <div class="w-full bg-slate-100 h-3 rounded-full mt-2">
                            <div class="h-3 rounded-full bg-blue-600 transition-all duration-1000" 
                                 style="width: {{ min($saving->progress, 100) }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-emerald-500 rounded-[2.5rem] p-8 text-white shadow-lg shadow-emerald-200">
                    <h3 class="font-bold text-lg mb-4">Isi Celengan Lagi?</h3>
                    <form method="POST" action="{{ route('savings.add', $saving->id) }}" class="space-y-3">
                        @csrf
                        <input type="number" name="amount" placeholder="Masukkan nominal..." required
                            class="w-full bg-white/20 border-none placeholder-white/60 text-white rounded-2xl px-5 py-4 font-bold focus:ring-2 focus:ring-white transition">
                        <button type="submit" class="w-full bg-white text-emerald-600 font-black py-4 rounded-2xl hover:bg-emerald-50 transition shadow-md">
                            Tambah Saldo
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 shadow-sm h-full">
                    <h2 class="text-slate-900 text-xl font-black mb-6 flex items-center gap-3">
                        Riwayat Menabung
                        <span class="px-3 py-1 bg-slate-100 text-slate-500 text-xs rounded-full">{{ count($saving->logs ?? []) }} Catatan</span>
                    </h2>

                    <div class="space-y-4">
                        {{-- Asumsi Anda memiliki relasi atau data log di $saving->logs --}}
                        @forelse ($saving->logs ?? [] as $log)
                            <div class="flex items-center justify-between p-5 rounded-3xl bg-slate-50 border border-transparent hover:border-blue-100 transition-all">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-emerald-500 shadow-sm">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-slate-900 font-bold">+ Rp {{ number_format($log->amount) }}</p>
                                        <p class="text-slate-400 text-xs font-medium">{{ $log->created_at->format('d M Y • H:i') }}</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full">
                                    Berhasil
                                </span>
                            </div>
                        @empty
                            <div class="py-20 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <p class="text-slate-400 font-bold">Belum ada riwayat pengisian</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>