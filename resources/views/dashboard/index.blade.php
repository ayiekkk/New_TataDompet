<x-app-layout>
    <div class="">
        {{-- HEADER --}}
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Ringkasan Keuangan</h1>
            <p class="text-slate-500 font-medium mt-1">{{ now()->format('d F Y') }} — <span class="text-slate-400">Laporan Real-time</span></p>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10 relative z-10">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-blue-900/5 hover:shadow-blue-900/10 hover:-translate-y-2 transition-all duration-300 flex items-center gap-7 group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 shadow-inner group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Total Saldo</p>
                    <p class="text-3xl font-black text-slate-800 mt-1">Rp{{ number_format($balance, 0, ',', '.') }}</p>
                </div>     
            </div> 

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-emerald-900/5 hover:shadow-emerald-900/10 hover:-translate-y-2 transition-all duration-300 flex items-center gap-7 group">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 shadow-inner group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Pemasukan</p>
                    <p class="text-3xl font-black text-emerald-600 mt-1">Rp{{ number_format($monthlyIncome, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-rose-900/5 hover:shadow-rose-900/10 hover:-translate-y-2 transition-all duration-300 flex items-center gap-7 group">
                <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-500 shadow-inner group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Pengeluaran</p>
                    <p class="text-3xl font-black text-rose-600 mt-1">Rp{{ number_format($monthlyExpense, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        {{-- CHARTS SECTIONS --}}
        <div class="grid grid-cols-1 gap-8 relative z-0">
            <div class="bg-white p-9 rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-blue-900/5">
                <h2 class="text-xl font-extrabold text-slate-800 mb-8 tracking-tight">Tren Arus Kas</h2>
                <div class="h-80">
                    <canvas id="financialChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            // Menambahkan interaksi hover yang lebih canggih
            interaction: { mode: 'index', intersect: false },
            plugins: { 
                legend: { 
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 25,
                        font: { weight: 'bold', family: 'Inter, sans-serif' },
                        color: '#64748b' // slate-500
                    }
                },
                // Menambahkan tooltip kustom agar nominal uang rapi
                tooltip: {
                    backgroundColor: '#1e293b', // slate-800
                    titleFont: { weight: 'black', size: 14 },
                    bodyFont: { size: 13 },
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) { label += ': '; }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { display: false },
                    ticks: {
                        color: '#94a3b8', // slate-400
                        font: { weight: 'bold' },
                        // Format ribuan di sumbu Y
                        callback: function(value) { return 'Rp' + value.toLocaleString('id-ID'); }
                    }
                },
                x: { 
                    grid: { display: false },
                    ticks: { color: '#94a3b8', font: { weight: 'bold' } }
                }
            },
            // Animasi chart saat muncul pertama kali
            animation: { duration: 2000, easing: 'easeOutQuart' },
            // Efek interaktif: memudarkan garis lain saat di-hover
            hover: { mode: 'index', intersect: false, onHover: function(e, el, chart) {
                if (el.length > 0) {
                    chart.data.datasets.forEach((dataset, i) => {
                        chart.getDatasetMeta(i).hidden = i !== el[0].datasetIndex;
                    });
                } else {
                    chart.data.datasets.forEach((dataset, i) => { chart.getDatasetMeta(i).hidden = false; });
                }
                chart.update('none');
            }}
        };

        new Chart(document.getElementById('financialChart'), {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [
                    { 
                        label: 'Pemasukan', 
                        data: @json($incomeData), 
                        borderColor: '#10b981', 
                        borderWidth: 4, 
                        tension: 0.4, 
                        pointRadius: 0,
                        // Efek Glow Hijau
                        shadowColor: 'rgba(16, 185, 129, 0.4)',
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4
                    },
                    { 
                        label: 'Pengeluaran', 
                        data: @json($expenseData), 
                        borderColor: '#e11d48', 
                        borderWidth: 4, 
                        tension: 0.4, 
                        pointRadius: 0,
                        // Efek Glow Merah
                        shadowColor: 'rgba(225, 29, 72, 0.4)',
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowOffsetY: 4
                    }
                ]
            },
            options: chartOptions,
            // Plugin kustom untuk mengaktifkan efek shadow (glow)
            plugins: [{
                beforeDatasetsDraw: function(chart) {
                    const ctx = chart.ctx;
                    chart.data.datasets.forEach((dataset, i) => {
                        const meta = chart.getDatasetMeta(i);
                        if (!meta.hidden) {
                            ctx.save();
                            ctx.shadowColor = dataset.shadowColor;
                            ctx.shadowBlur = dataset.shadowBlur;
                            ctx.shadowOffsetX = dataset.shadowOffsetX;
                            ctx.shadowOffsetY = dataset.shadowOffsetY;
                        }
                    });
                },
                afterDatasetsDraw: function(chart) {
                    chart.ctx.restore();
                }
            }]
        });
    </script>
</x-app-layout>