<aside
    class="w-64 bg-gradient-to-b from-blue-primary via-blue-dark to-[#172554] flex flex-col overflow-y-auto flex-shrink-0">

    <!-- Logo -->
    <div class="flex justify-center items-center gap-2.5 px-5 py-6 border-b border-white/10">
        <span class="text-white font-bold text-xl tracking-tight">
            TATA <span class="text-blue-lighter">DOMPET</span>
        </span>
    </div>

    <!-- Helper -->
    @php
        function navClass($route) {
            return request()->routeIs($route)
                ? 'bg-white/15 ring-1 ring-white/10 text-white'
                : 'hover:bg-white/8 text-blue-lighter/60';
        }

        function iconClass($route) {
            return request()->routeIs($route)
                ? 'bg-blue-lighter/20'
                : 'bg-white/8';
        }
    @endphp

    <!-- Nav -->
    <nav class="flex-1 px-3 pt-5 pb-2 flex flex-col gap-0.5">

        <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-blue-lighter/40 px-2 mb-2">
            Main
        </p>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition-all duration-150 relative {{ navClass('dashboard') }}">
            
            @if(request()->routeIs('dashboard'))
                <span class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[55%] bg-blue-lighter rounded-r-full"></span>
            @endif

            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('dashboard') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M3 12l7-7 7 7M5 10v10h14V10"/>
                </svg>
            </span>

            <span class="text-[13px] font-semibold">Dashboard</span>
        </a>

        <!-- Transaksi -->
        <a href="{{ route('transactions.index') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('transactions.*') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('transactions.*') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M4 7h16M4 17h16"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Transaksi</span>
        </a>

        <!-- Anggaran -->
        <a href="#"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('budgets.*') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('budgets.*') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5v14"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Anggaran</span>
        </a>

        <!-- Laporan -->
        <a href="#"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('reports') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('reports') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M4 4h16v16H4z"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Laporan</span>
        </a>

        <!-- Kalender -->
        <a href="#"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('calendar') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('calendar') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M3 8h18M3 4h18v16H3z"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Kalender</span>
        </a>

        <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-blue-lighter/40 px-2 mt-4 mb-2">
            Keuangan
        </p>

        <!-- Tabungan -->
        <a href="{{ route('savings.index') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('savings.*') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('savings.*') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M3 7h18v10H3z"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Tabungan</span>
        </a>

        <!-- Categories -->
        <a href="{{ route('categories.index') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('categories.*') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('categories.*') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M5 5h14v14H5z"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Categories</span>
        </a>

        <!-- Pengaturan -->
        <a href="#"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ navClass('settings') }}">
            
            <span class="w-[30px] h-[30px] rounded-lg flex items-center justify-center {{ iconClass('settings') }}">
                <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M12 6v6l4 2"/>
                </svg>
            </span>

            <span class="text-[13px] font-medium">Pengaturan</span>
        </a>

    </nav>

    <!-- Footer -->
    <a href="{{ route('profile.edit') }}"
        class="flex items-center gap-2.5 px-4 py-3 border-t border-white/10 hover:bg-white/5">

        <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-bold">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>

        <p class="text-white text-[12px] font-semibold truncate">
            {{ Auth::user()->name }}
        </p>

    </a>

</aside>