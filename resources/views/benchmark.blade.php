<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Benchmark - MySQL vs MongoDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .chart-container { position: relative; height: 300px; width: 100%; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-gray-800">
                        📊 Dummy Data Generator
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('benchmark') }}" class="px-3 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-md border border-blue-200 hover:bg-blue-100 transition">
                        Benchmark
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Database Benchmark</h1>
            <p class="text-gray-600">
                Membandingkan waktu eksekusi query antara 
                <span class="font-semibold text-green-600">MySQL</span> dan 
                <span class="font-semibold text-red-600">MongoDB</span>.
            </p>
        </div>
        <div class="bg-white rounded-xl shadow border border-gray-200 p-6 mb-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan Benchmark</h2>
            <form method="GET" action="{{ route('benchmark') }}" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Iterasi Pengujian</label>
                    <input type="number" name="iterations" value="{{ $iterations }}" min="1" max="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
                <button type="submit" name="run" value="1" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition shadow-sm">
                    Jalankan Benchmark
                </button>
                <a href="{{ route('benchmark') }}" class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition">Reset</a>
            </form>
            <p class="text-xs text-gray-500 mt-3">Setiap query dijalankan berulang kali sesuai iterasi, lalu dihitung rata-rata, minimum, dan maksimum waktu eksekusi.</p>
        </div>

        @if (request()->has('run'))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="bg-green-50 border-b border-green-100 px-6 py-4">
                            <h2 class="text-lg font-bold text-green-800 flex items-center gap-2">🗄️ MySQL</h2>
                            <p class="text-sm text-green-600 mt-1">Relational Database</p>
                        </div>
                        <div class="p-6 overflow-x-auto">
                            <table class="min-w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600">Query</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Min (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Max (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Avg (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Total (ms)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($mysql as $result)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono">{{ $result['name'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono text-right">{{ $result['min'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono text-right">{{ $result['max'] }}</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-blue-600 text-right">{{ $result['avg'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 font-mono text-right">{{ $result['total'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                        <div class="bg-red-50 border-b border-red-100 px-6 py-4">
                            <h2 class="text-lg font-bold text-red-800 flex items-center gap-2">🍃 MongoDB</h2>
                            <p class="text-sm text-red-600 mt-1">Document Database</p>
                        </div>
                        <div class="p-6 overflow-x-auto">
                            <table class="min-w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600">Query</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Min (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Max (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Avg (ms)</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-gray-600 text-right">Total (ms)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($mongodb as $result)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono">{{ $result['name'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono text-right">{{ $result['min'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-800 font-mono text-right">{{ $result['max'] }}</td>
                                            <td class="px-4 py-3 text-sm font-semibold text-red-600 text-right">{{ $result['avg'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 font-mono text-right">{{ $result['total'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8">
                <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-800 mb-6">Perbandingan Waktu Eksekusi (Rata-rata)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="chart-container"><canvas id="avgTimeChart"></canvas></div>
                        <div class="chart-container"><canvas id="totalTimeChart"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="mt-8 bg-blue-50 rounded-xl border border-blue-100 p-6">
                <h2 class="text-lg font-bold text-blue-800 mb-4">Ringkasan Hasil</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-blue-100">
                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Total Query MySQL</p>
                        <p class="text-2xl font-bold text-gray-900 font-mono">{{ count($mysql) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-blue-100">
                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Total Query MongoDB</p>
                        <p class="text-2xl font-bold text-gray-900 font-mono">{{ count($mongodb) }}</p>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-blue-100">
                        <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Iterasi</p>
                        <p class="text-2xl font-bold text-gray-900 font-mono">{{ $iterations }}</p>
                    </div>
                </div>
            </div>

        @endif

        <div class="mt-8 bg-white rounded-xl shadow border border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Tentang Benchmark</h2>
            <ul class="list-disc list-inside text-gray-600 space-y-2 text-sm">
                <li>MySQL menggunakan Eloquent ORM dengan relasi departments dan employees.</li>
                <li>MongoDB menggunakan collection activity_logs dan notifications.</li>
                <li>Waktu diukur dalam milidetik (ms) menggunakan microtime(true) PHP.</li>
                <li>Hasil ditampilkan sebagai rata-rata dari semua iterasi yang dijalankan.</li>
                <li>Semakin banyak iterasi, semakin akurat hasil perbandingan.</li>
            </ul>
        </div>

    </div>

    <script>
        const mysqlData = @json($mysql);
        const mongoData = @json($mongodb);

        const avgCtx = document.getElementById('avgTimeChart').getContext('2d');
        new Chart(avgCtx, {
            type: 'bar',
            data: {
                labels: mysqlData.map(m => m.name.replace(/_/g, ' ')),
                datasets: [
                    { label: 'MySQL (ms)', data: mysqlData.map(m => m.avg), backgroundColor: 'rgba(16, 185, 129, 0.7)', borderColor: 'rgba(16, 185, 129, 1)', borderWidth: 1 },
                    { label: 'MongoDB (ms)', data: mongoData.map(m => m.avg), backgroundColor: 'rgba(239, 68, 68, 0.7)', borderColor: 'rgba(239, 68, 68, 1)', borderWidth: 1 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { title: { display: true, text: 'Rata-rata Waktu Eksekusi per Query' }, legend: { position: 'top' } }, scales: { y: { beginAtZero: true, title: { display: true, text: 'Waktu (ms)' } } } }
        });

        const totalCtx = document.getElementById('totalTimeChart').getContext('2d');
        new Chart(totalCtx, {
            type: 'bar',
            data: {
                labels: mysqlData.map(m => m.name.replace(/_/g, ' ')),
                datasets: [
                    { label: 'MySQL Total (ms)', data: mysqlData.map(m => m.total), backgroundColor: 'rgba(16, 185, 129, 0.7)', borderColor: 'rgba(16, 185, 129, 1)', borderWidth: 1 },
                    { label: 'MongoDB Total (ms)', data: mongoData.map(m => m.total), backgroundColor: 'rgba(239, 68, 68, 0.7)', borderColor: 'rgba(239, 68, 68, 1)', borderWidth: 1 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { title: { display: true, text: 'Total Waktu Eksekusi (Semua Iterasi)' }, legend: { position: 'top' } }, scales: { y: { beginAtZero: true, title: { display: true, text: 'Waktu (ms)' } } } }
        });
    </script>
</body>
</html>