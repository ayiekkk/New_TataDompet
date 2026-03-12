<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Dashboard</h1>
        <p class="text-gray-600 ">Selamat datang di TataDompet, {{ Auth::user()->name }}! Di sini Anda dapat mengelola
            keuangan pribadi Anda dengan mudah dan efisien. Gunakan menu di sebelah kiri untuk mengakses fitur-fitur
            seperti laporan keuangan, kalender, tabungan, investasi, dan pengaturan akun. Mulailah menjelajahi dan
            optimalkan keuangan Anda hari ini!</p>
    </div>
    <div class="grid grid-cols-6 gap-4 grid-rows-2 p-6">
        <div class="p-6 bg-white rounded-lg shadow-md col-span-2">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Ringkasan Keuangan</h2>
            <p class="text-gray-600">Lihat ringkasan keuangan Anda, termasuk total tabungan, investasi, dan pengeluaran
                bulanan.</p>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md col-span-2">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Laporan Keuangan</h2>
            <p class="text-gray-600">Analisis laporan keuangan Anda untuk memahami pola pengeluaran dan menemukan peluang
                untuk menghemat lebih banyak.</p>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md col-span-2">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Kalender</h2>
            <p class="text-gray-600">Kelola jadwal keuangan Anda dengan kalender yang mudah digunakan.</p>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md col-span-3">
            <canvas id="financialChart"></canvas>
        </div>
        <div class="p-6 bg-white rounded-lg shadow-md col-span-3">
            <canvas id="calendarChart"></canvas>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financialChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
                datasets: [{
                    label: 'Pengeluaran',
                    data: [120000, 190000, 300000, 250000, 220000],
                    borderWidth: 1,
                }, {
                    label: 'Pemasukan',
                    data: [13333, 20000, 5000, 15000, 10000],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true
            }
        });
    </script>
</x-app-layout>
