<aside class="w-64 bg-white flex flex-col overflow-y-auto flex-shrink-0 border-r border-slate-100 shadow-[4px_0_24px_rgba(0,0,0,0.02)]">

    <div class="flex items-center gap-3 px-6 py-8">
        <div class="w-10 h-10 bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-100">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <span class="text-slate-900 font-black text-xl tracking-tighter">
            TATA <span class="text-blue-600">DOMPET</span>
        </span>
    </div>

    @php
        function navClass($route) {
            return request()->routeIs($route)
                ? 'bg-blue-50 text-blue-600 ring-1 ring-blue-100'
                : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50';
        }

        function iconClass($route) {
            return request()->routeIs($route)
                ? 'bg-blue-600 text-white shadow-md shadow-blue-100'
                : 'bg-slate-100 text-slate-400 group-hover:bg-slate-200';
        }
    @endphp

    <nav class="flex-1 px-4 flex flex-col gap-1.5">

        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300 px-3 mb-2 mt-2">
            Main Menu
        </p>

        <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 {{ navClass('dashboard') }}">
            <span class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ iconClass('dashboard') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M3 12l7-7 7 7M5 10v10h14V10"/>
                </svg>
            </span>
            <span class="text-[14px] font-bold">Dashboard</span>
        </a>

        <a href="{{ route('transactions.index') }}" class="group flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 {{ navClass('transactions.*') }}">
            <span class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ iconClass('transactions.*') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M4 7h16M4 17h16"/>
                </svg>
            </span>
            <span class="text-[14px] font-bold">Transaksi</span>
        </a>

        <a href="{{ route('savings.index') }}" class="group flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 {{ navClass('savings.*') }}">
            <span class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ iconClass('savings.*') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M3 7h18v10H3z"/>
                </svg>
            </span>
            <span class="text-[14px] font-bold">Tabungan</span>
        </a>

        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-300 px-3 mb-2 mt-6">
            Master Data
        </p>

        <a href="{{ route('categories.index') }}" class="group flex items-center gap-3 px-3 py-3 rounded-2xl transition-all duration-200 {{ navClass('categories.*') }}">
            <span class="w-9 h-9 rounded-xl flex items-center justify-center transition-all {{ iconClass('categories.*') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M5 5h14v14H5z"/>
                </svg>
            </span>
            <span class="text-[14px] font-bold">Kategori</span>
        </a>

    </nav>

    <div class="p-4 mt-auto">
    <a href="{{ route('profile.edit') }}" 
       class="group bg-slate-50 rounded-[2rem] p-2 flex items-center gap-3 border border-slate-100 hover:bg-white hover:border-blue-100 hover:shadow-md hover:shadow-blue-900/5 transition-all duration-200">
        
        <div class="w-10 h-10 rounded-2xl bg-blue-600 flex items-center justify-center text-white text-sm font-black shadow-lg shadow-blue-100 group-hover:scale-105 transition-transform uppercase">
            {{ substr(Auth::user()->name, 0, 2) }}
        </div>
        
        <div class="flex-1 min-w-0">
            <p class="text-slate-900 text-sm font-black truncate group-hover:text-blue-600 transition-colors">
                {{ Auth::user()->name }}
            </p>
            <p class="text-slate-400 text-[10px] font-bold truncate">
                Pengguna Aktif
            </p>
        </div>

        <div class="pr-2 opacity-0 group-hover:opacity-100 transition-opacity">
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
            </svg>
        </div>
    </a>
</div>

</aside>