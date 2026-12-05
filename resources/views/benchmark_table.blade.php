<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Perbandingan MySQL vs MongoDB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex min-h-16 max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-semibold text-slate-900">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-lg text-white">DB</span>
                <span>Database Benchmark</span>
            </a>
            <div class="flex items-center gap-2 text-sm font-medium">
                <a href="{{ route('benchmark') }}" class="rounded-lg px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Benchmark Grafik</a>
                <a href="{{ route('benchmark.table') }}" aria-current="page" class="rounded-lg bg-blue-50 px-3 py-2 text-blue-700">Tabel Perbandingan</a>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <header class="mb-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-blue-700">Perbandingan performa</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">MySQL vs MongoDB</h1>
            <p class="mt-3 max-w-2xl text-base leading-7 text-slate-600">
                Jalankan operasi pada kedua database dan bandingkan waktu eksekusi setiap pengujian.
            </p>
        </header>

        <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="settings-title">
            <div class="mb-5">
                <h2 id="settings-title" class="text-lg font-semibold text-slate-900">Pengaturan pengujian</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih jumlah data yang akan disiapkan sebelum benchmark dijalankan.</p>
            </div>

            <form method="GET" action="{{ route('benchmark.table') }}" class="flex flex-col items-stretch gap-4 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="record_size" class="mb-2 block text-sm font-medium text-slate-700">Jumlah data</label>
                    <select id="record_size" name="record_size" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        @foreach ($record_sizes as $size)
                            <option value="{{ $size }}" {{ $record_size == $size ? 'selected' : '' }}>
                                {{ number_format($size) }} record
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" name="run_table" value="1" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Jalankan pengujian
                    </button>
                    <a href="{{ route('benchmark.table') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        @if (request()->has('run_table'))
            <section aria-labelledby="results-title" aria-live="polite">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-emerald-700">Hasil benchmark</p>
                        <h2 id="results-title" class="text-2xl font-bold tracking-tight text-slate-950">Waktu setiap pengujian</h2>
                    </div>
                    <span class="inline-flex w-fit items-center rounded-full bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-600">
                        {{ number_format($record_size) }} record per database
                    </span>
                </div>

                <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-sm text-slate-500">Operasi yang diuji</p>
                        <p class="mt-1 text-2xl font-bold text-slate-900">{{ count($data) }}</p>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <p class="text-sm font-medium text-emerald-800">Database relasional</p>
                        <p class="mt-1 text-xl font-bold text-emerald-950">MySQL</p>
                    </div>
                    <div class="rounded-xl border border-rose-200 bg-rose-50 p-4">
                        <p class="text-sm font-medium text-rose-800">Database dokumen</p>
                        <p class="mt-1 text-xl font-bold text-rose-950">MongoDB</p>
                    </div>
                </div>

                @if (count($data))
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-left">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Operasi</th>
                                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-emerald-700">MySQL · ms</th>
                                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-right text-xs font-semibold uppercase tracking-wider text-rose-700">MongoDB · ms</th>
                                        <th scope="col" class="whitespace-nowrap px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Perbandingan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($data as $row)
                                        <tr class="transition hover:bg-slate-50">
                                            <th scope="row" class="whitespace-nowrap px-5 py-4 font-medium text-slate-900">
                                                <span class="inline-flex rounded-md bg-slate-100 px-2.5 py-1 font-mono text-sm">{{ $row['operation'] }}</span>
                                            </th>
                                            <td class="whitespace-nowrap px-5 py-4 text-right font-mono text-base font-semibold text-emerald-800">
                                                {{ number_format($row['mysql_ms'], 4, '.', ',') }}
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4 text-right font-mono text-base font-semibold text-rose-800">
                                                {{ number_format($row['mongodb_ms'], 4, '.', ',') }}
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4">
                                                @if ($row['mysql_ms'] < $row['mongodb_ms'])
                                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">MySQL lebih cepat</span>
                                                    @if ($row['mysql_ms'] > 0)
                                                        <p class="mt-1 text-xs text-slate-500">MongoDB {{ number_format(abs($row['diff_percent']), 2) }}% lebih lambat</p>
                                                    @endif
                                                @elseif ($row['mongodb_ms'] < $row['mysql_ms'])
                                                    <span class="inline-flex rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800">MongoDB lebih cepat</span>
                                                    @if ($row['mysql_ms'] > 0)
                                                        <p class="mt-1 text-xs text-slate-500">MongoDB {{ number_format(abs($row['diff_percent']), 2) }}% lebih cepat</p>
                                                    @endif
                                                @else
                                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">Waktu setara</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="border-t border-slate-200 bg-slate-50 px-5 py-4 text-sm leading-6 text-slate-600">
                            Waktu diukur dalam milidetik (ms) untuk satu kali eksekusi tiap operasi. Persiapan data dilakukan sebelum pengukuran.
                        </div>
                    </div>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
                        Belum ada hasil pengujian untuk ditampilkan.
                    </div>
                @endif
            </section>
        @else
            <section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-xl text-blue-700">↗</div>
                <h2 class="mt-4 text-lg font-semibold text-slate-900">Hasil benchmark akan muncul di sini</h2>
                <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-600">
                    Pilih jumlah data, lalu jalankan pengujian untuk melihat waktu SELECT, INSERT, UPDATE, DELETE, SUM(), dan COUNT() pada masing-masing database.
                </p>
            </section>
        @endif

        <footer class="mt-8 rounded-xl border border-blue-100 bg-blue-50 p-5">
            <h2 class="text-sm font-semibold text-blue-950">Tentang hasil pengukuran</h2>
            <p class="mt-1 text-sm leading-6 text-blue-900">
                Angka pada tabel menunjukkan waktu eksekusi operasi di MySQL dan MongoDB. Data benchmark disiapkan terlebih dahulu; operasi tulis dapat mengubah data di database.
            </p>
        </footer>
    </main>
</body>
</html>
