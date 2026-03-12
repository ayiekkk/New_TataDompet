<div class="flex mi-h-screen">

    <!-- Sidebar -->
    <aside class="flex flex-col w-64 min-h-screen bg-gradient-to-b from-blue-primary via-blue-dark to-[#172554] flex-shrink-0">

    <!-- Logo -->
    <div class="flex justify-center items-center gap-2.5 px-5 py-6 border-b border-white/10 ">
      <span class="text-white font-bold text-xl tracking-tight">TATA <span class="text-blue-lighter">DOMPET</span></span>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 pt-5 pb-2 flex flex-col gap-0.5">

      <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-blue-lighter/40 px-2 mb-2">Main</p>

      <!-- Dashboard (active) -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 bg-white/15 ring-1 ring-white/10 relative">
        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-[3px] h-[55%] bg-blue-lighter rounded-r-full"></span>
        <span class="w-[30px] h-[30px] rounded-lg bg-blue-lighter/20 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
        </span>
        <span class="text-white text-[13px] font-semibold">Dashboard</span>
      </a>

      <!-- Transaksi -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M8 7h12m0 0l-4-4m4 4l-4 4M4 17h12m0 0l-4-4m4 4l-4 4"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Transaksi</span>
        <span class="ml-auto bg-blue-secondary text-white text-[9px] font-bold font-mono px-1.5 py-0.5 rounded-full">12</span>
      </a>

      <!-- Anggaran -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Anggaran</span>
      </a>

      <!-- Laporan -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Laporan</span>
      </a>

      <!-- Kalender -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Kalender</span>
      </a>

      <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-blue-lighter/40 px-2 mt-4 mb-2">Keuangan</p>

      <!-- Tabungan -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Tabungan</span>
      </a>

      <!-- Investasi -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Investasi</span>
        <span class="ml-auto text-emerald-400 text-[10px] font-mono font-semibold">+8.2%</span>
      </a>

      <!-- Pengaturan -->
      <a href="#" onclick="setActive(event,this)" class="nav-item flex items-center gap-2.5 px-3 py-2.5 rounded-xl cursor-pointer transition-all duration-150 hover:bg-white/8 relative">
        <span class="w-[30px] h-[30px] rounded-lg bg-white/8 flex items-center justify-center flex-shrink-0">
          <svg class="w-[15px] h-[15px] stroke-blue-lighter/60" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </span>
        <span class="text-blue-lighter/60 text-[13px] font-medium">Pengaturan</span>
      </a>

    </nav>

    <!-- User Footer -->
    <div class="flex items-center gap-2.5 px-4 py-3 border-t border-white/10 hover:bg-white/5 transition-colors cursor-pointer">
      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-light to-blue-primary flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0 ring-2 ring-blue-lighter/30">
        AR
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-white text-[12px] font-semibold truncate">{{ Auth::user()->name }}</p>
        <p class="text-blue-lighter/40 text-[10px] truncate">Finance Manager</p>
      </div>
      <div class="flex flex-col gap-[3px] flex-shrink-0">
        <span class="w-[3px] h-[3px] rounded-full bg-blue-lighter/40 block"></span>
        <span class="w-[3px] h-[3px] rounded-full bg-blue-lighter/40 block"></span>
        <span class="w-[3px] h-[3px] rounded-full bg-blue-lighter/40 block"></span>
      </div>
    </div>

  </aside>

</div>