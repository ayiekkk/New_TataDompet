<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 ">Dashboard</h1>
    </div>

    {{-- CARD KECIL --}}
    <div class="grid grid-cols-6 gap-4 p-4">
        <div class="p-6 bg-white rounded-2xl shadow-md col-span-2">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Saldo</h2>
            <p class="text-2xl font-bold text-gray-800">
                Rp.{{ number_format($balance, 0, ',', '.') }}
            </p>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-md col-span-2">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Pemasukan</h2>
            <p class="text-2xl font-bold text-green-600">
                Rp.{{ number_format($monthlyIncome, 0, ',', '.') }}
            </p>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-md col-span-2">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Pengeluaran</h2>
            <p class="text-2xl font-bold text-red-600">
                Rp.{{ number_format($monthlyExpense, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- CHART --}}
    <div class="grid grid-cols-6 gap-4 px-6 pb-6">
        <div class="p-6 bg-white rounded-2xl shadow-md col-span-3">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Grafik Keuangan</h2>
            <canvas id="financialChart" class="w-full h-64"></canvas>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-md col-span-3">
            <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Kategori</h2>
            <canvas id="expensePieChart" class="h-64"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($labels);
        const incomeData = @json($incomeData);
        const expenseData = @json($expenseData);

        const ctx = document.getElementById('financialChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                        label: 'Pengeluaran',
                        data: expenseData,
                        borderWidth: 2
                    },
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true
            }
        });

        const pieLabels = @json($pieLabels);
        const pieData = @json($pieData);

        const pieCtx = document.getElementById('expensePieChart');

        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: pieLabels,
                datasets: [{
                    label: 'Persentase',
                    data: pieData,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
</x-app-layout>
