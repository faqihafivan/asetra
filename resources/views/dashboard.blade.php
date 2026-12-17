<x-app-layout>
    @section('page_title', 'Dashboard')

    <div class="space-y-6">

        {{-- EXECUTIVE COMPACT COMMAND BANNER --}}
        <div class="relative overflow-hidden rounded-2xl bg-[#0B1120] border border-slate-800 p-5 md:p-6 shadow-sm">
            <div class="absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 24px 24px;"></div>
            <div class="absolute -top-16 -right-16 w-64 h-64 bg-sky-500/15 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="text-white">
                    <p class="text-sky-400 text-[11px] font-semibold uppercase tracking-widest mb-1">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} &bull; {{ $setting->active_semester }}
                    </p>
                    <h1 class="text-xl md:text-2xl font-extrabold tracking-tight leading-tight">
                        Selamat Datang, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-slate-300 text-xs md:text-sm mt-1">
                        Kendali aset, KIR F4, galeri dokumentasi, &amp; persediaan <strong>{{ $setting->school_name }}</strong>.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('procurements.create') }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white text-slate-900 font-bold text-xs rounded-xl shadow hover:bg-slate-100 transition active:scale-95">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Catat Pengadaan
                    </a>
                    <a href="{{ route('asset_mutations.create') }}"
                       class="inline-flex items-center px-3.5 py-2 bg-white/10 border border-white/15 text-white font-semibold text-xs rounded-xl hover:bg-white/15 transition">
                        Mutasi Aset (BAST)
                    </a>
                    <a href="{{ route('kir.index') }}"
                       class="inline-flex items-center px-3.5 py-2 bg-white/10 border border-white/15 text-white font-semibold text-xs rounded-xl hover:bg-white/15 transition">
                        Cetak KIR F4
                    </a>
                    <a href="{{ route('item_exits.create') }}"
                       class="inline-flex items-center px-3.5 py-2 bg-white/10 border border-white/15 text-white font-semibold text-xs rounded-xl hover:bg-white/15 transition">
                        Catat ATK / Bahan Keluar
                    </a>
                </div>
            </div>
        </div>

        {{-- KPI CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:border-slate-300 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Katalog Barang</span>
                    <div class="p-2 bg-sky-50 text-sky-600 rounded-xl"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></div>
                </div>
                <p class="text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">{{ $totalItems }}</p>
                <a href="{{ route('items.index') }}" class="text-xs text-sky-600 font-semibold hover:underline mt-2 inline-block">Kelola Katalog</a>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:border-slate-300 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pengadaan Masuk</span>
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                </div>
                <p class="text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">{{ $totalProcurements }}</p>
                <a href="{{ route('procurements.index') }}" class="text-xs text-emerald-600 font-semibold hover:underline mt-2 inline-block">Riwayat Pengadaan</a>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:border-slate-300 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Distribusi Keluar</span>
                    <div class="p-2 bg-amber-50 text-amber-600 rounded-xl"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg></div>
                </div>
                <p class="text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">{{ $totalItemExits }}</p>
                <a href="{{ route('item_exits.index') }}" class="text-xs text-amber-600 font-semibold hover:underline mt-2 inline-block">Lihat Pengeluaran</a>
            </div>

            <div class="bg-slate-900 dark:bg-slate-800 rounded-2xl p-5 border border-slate-800 shadow-sm text-white">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Nilai Inventaris</span>
                    <div class="p-2 bg-white/10 text-sky-400 rounded-xl"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                </div>
                <p class="text-2xl font-extrabold leading-tight tabular-nums">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-2">Total aset aktif &amp; persediaan</p>
            </div>
        </div>

        {{-- KONDISI UNIT ASET & PEMINJAMAN AKTIF --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Kondisi Fisik Unit Aset Ber-KIR ({{ $totalAssetUnits }} Unit)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi real-time kondisi Baik, Kurang Baik, Rusak Berat &amp; Hilang</p>
                    </div>
                    <a href="{{ route('asset_units.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">Kelola Unit</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3.5 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/70 dark:border-emerald-900">
                        <p class="text-xs font-semibold text-emerald-700 dark:text-emerald-400">Baik (B)</p>
                        <p class="text-2xl font-extrabold text-emerald-900 dark:text-emerald-300 mt-1 tabular-nums">{{ $conditionCounts['B'] }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/70 dark:border-amber-900">
                        <p class="text-xs font-semibold text-amber-700 dark:text-amber-400">Kurang Baik (KB)</p>
                        <p class="text-2xl font-extrabold text-amber-900 dark:text-amber-300 mt-1 tabular-nums">{{ $conditionCounts['KB'] }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/70 dark:border-rose-900">
                        <p class="text-xs font-semibold text-rose-700 dark:text-rose-400">Rusak Berat (RB)</p>
                        <p class="text-2xl font-extrabold text-rose-900 dark:text-rose-300 mt-1 tabular-nums">{{ $conditionCounts['RB'] }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Hilang</p>
                        <p class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $conditionCounts['HILANG'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Peminjaman Alat Aktif</h3>
                        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $activeLoansCount }} dipinjam &bull; <span class="text-rose-600 font-semibold">{{ $overdueLoansCount }} terlambat</span></p>
                    </div>
                    <a href="{{ route('asset_loans.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-2 max-h-32 overflow-y-auto">
                    @forelse($activeLoans as $loan)
                        <div class="flex items-center justify-between text-xs p-2.5 rounded-xl border {{ $loan->isOverdue() ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-slate-50 border-slate-200/70 dark:bg-slate-800' }}">
                            <div class="min-w-0">
                                <p class="font-bold truncate">{{ $loan->assetUnit?->item?->name }}</p>
                                <p class="text-[11px] opacity-75">{{ $loan->borrower_name }} ({{ $loan->due_date?->format('d/m') }})</p>
                            </div>
                            <span class="font-mono text-[11px] font-bold ml-2 shrink-0 tabular-nums">{{ $loan->assetUnit?->asset_code }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-5 text-center">Tidak ada alat yang sedang dipinjam.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- CHARTS --}}
        @php
            $yearlyProcurementTotal = array_sum($procurementValues);
            $yearlyExitsTotal = array_sum($exitValues);
            $hasProcurementData = $yearlyProcurementTotal > 0;
            $hasExitsData = $yearlyExitsTotal > 0;
        @endphp
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-5">
                <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Statistik Pengadaan</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Nilai belanja pengadaan per bulan ({{ date('Y') }})</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-sky-50 dark:bg-sky-950/40 border border-sky-200/70 dark:border-sky-800 text-xs font-bold text-sky-700 dark:text-sky-300 tabular-nums">
                        Total {{ date('Y') }}: Rp {{ number_format($yearlyProcurementTotal, 0, ',', '.') }}
                    </span>
                </div>
                <div class="h-64 w-full flex items-center justify-center">
                    @if($hasProcurementData)
                        <canvas id="procurementChart"></canvas>
                    @else
                        <x-empty-state
                            title="Belum ada transaksi pengadaan tahun {{ date('Y') }}"
                            description="Grafik belanja per bulan akan otomatis muncul setelah nota pengadaan dicatat."
                            :actionUrl="Auth::user()->canOperate() ? route('procurements.create') : null"
                            actionLabel="Catat Pengadaan Pertama" />
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-5">
                <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Volume Barang Keluar</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Jumlah distribusi ATK &amp; bahan praktik per bulan ({{ date('Y') }})</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200/70 dark:border-amber-800 text-xs font-bold text-amber-700 dark:text-amber-300 tabular-nums">
                        Total {{ date('Y') }}: {{ number_format($yearlyExitsTotal, 0, ',', '.') }} unit
                    </span>
                </div>
                <div class="h-64 w-full flex items-center justify-center">
                    @if($hasExitsData)
                        <canvas id="exitsChart"></canvas>
                    @else
                        <x-empty-state
                            title="Belum ada distribusi ATK / bahan tahun {{ date('Y') }}"
                            description="Tren pemakaian ATK dan bahan praktik per bulan akan tampil otomatis di sini."
                            :actionUrl="Auth::user()->canOperate() ? route('item_exits.create') : null"
                            actionLabel="Catat Barang Keluar" />
                    @endif
                </div>
            </div>
        </div>

        {{-- LOW STOCK + AKTIVITAS TERBARU --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2.5">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Peringatan Stok Menipis (ATK &amp; Bahan Praktik)</h3>
                        @if($lowStockItems->isNotEmpty())
                            <span class="px-2 py-0.5 bg-rose-100 text-rose-700 text-xs font-bold rounded-full tabular-nums">{{ $lowStockItems->count() }}</span>
                        @endif
                    </div>
                    <a href="{{ route('items.index', ['low_stock' => 1]) }}" class="text-xs font-semibold text-sky-600 hover:underline">Lihat Semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50/80 dark:bg-slate-800/50">
                                <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Barang</th>
                                <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Lokasi</th>
                                <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Stok / Min</th>
                                <th class="px-5 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @forelse($lowStockItems as $item)
                                <tr class="hover:bg-rose-50/30 transition-colors">
                                    <td class="px-5 py-3.5">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                            <a href="{{ route('items.show', $item) }}" class="hover:text-sky-600 hover:underline">{{ $item->name }}</a>
                                        </p>
                                        <p class="text-xs font-mono text-slate-400 mt-0.5">{{ $item->code }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-sm text-slate-600 dark:text-slate-400">{{ $item->location?->name ?? '-' }}</td>
                                    <td class="px-5 py-3.5 tabular-nums">
                                        <div class="flex items-center gap-1.5 text-sm">
                                            <span class="font-bold text-rose-600">{{ $item->stock }}</span>
                                            <span class="text-slate-400">/</span>
                                            <span class="text-slate-500">{{ $item->min_stock }} {{ $item->unit }}</span>
                                        </div>
                                        <div class="mt-1.5 w-24 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-rose-500 rounded-full" style="width: {{ $item->min_stock > 0 ? min(100, round(($item->stock / $item->min_stock) * 100)) : 0 }}%"></div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-full">
                                            <span class="w-1.5 h-1.5 bg-rose-500 rounded-full animate-pulse inline-block"></span>
                                            Kritis
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center">
                                        <p class="text-sm font-bold text-emerald-700">Stok Aman!</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Semua ATK &amp; bahan praktik di atas batas minimal.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Aktivitas Terbaru</h3>
                </div>

                <div class="px-5 py-4 overflow-y-auto max-h-72">
                    @forelse($activities as $act)
                        <div class="flex gap-3 {{ !$loop->last ? 'mb-4 pb-4 border-b border-slate-100 dark:border-slate-800' : '' }}">
                            <div class="shrink-0 mt-0.5">
                                <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $act['type'] == 'procurement' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                    @if($act['type'] == 'procurement')
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                    @else
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ $act['title'] }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ $act['description'] }}</p>
                                <div class="flex items-center gap-1.5 mt-1 text-[11px] text-slate-400">
                                    <span>{{ $act['user'] }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $act['time']->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada aktivitas terekam.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Local Chart.js bundled via Vite --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = document.documentElement.classList.contains('dark');
            const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(15,23,42,0.05)';
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const months = @json($months);
            const idFormatter = new Intl.NumberFormat('id-ID');

            const formatRupiahShort = (v) => {
                if (v === 0) return 'Rp 0';
                if (v >= 1e9) return 'Rp ' + (v / 1e9).toFixed(v % 1e9 === 0 ? 0 : 1).replace('.', ',') + ' M';
                if (v >= 1e6) return 'Rp ' + (v / 1e6).toFixed(v % 1e6 === 0 ? 0 : 1).replace('.', ',') + ' Jt';
                if (v >= 1e3) return 'Rp ' + Math.round(v / 1e3) + ' Rb';
                return 'Rp ' + idFormatter.format(v);
            };

            const procEl = document.getElementById('procurementChart');
            if (procEl) {
                new Chart(procEl.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Nilai Pengadaan',
                            data: @json($procurementValues),
                            backgroundColor: 'rgba(2,132,199,0.85)',
                            hoverBackgroundColor: '#0369a1',
                            borderRadius: 6,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#f8fafc',
                                bodyColor: '#cbd5e1',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: (c) => 'Rp ' + idFormatter.format(c.parsed.y)
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                            y: {
                                beginAtZero: true,
                                min: 0,
                                suggestedMax: 1000000,
                                grid: { color: gridColor },
                                border: { display: false },
                                ticks: {
                                    color: textColor,
                                    font: { size: 11 },
                                    precision: 0,
                                    maxTicksLimit: 6,
                                    callback: formatRupiahShort
                                }
                            }
                        }
                    }
                });
            }

            const exitEl = document.getElementById('exitsChart');
            if (exitEl) {
                new Chart(exitEl.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Volume Keluar',
                            data: @json($exitValues),
                            borderColor: '#d97706',
                            backgroundColor: 'rgba(217,119,6,0.08)',
                            borderWidth: 2.5,
                            tension: 0.35,
                            fill: true,
                            pointBackgroundColor: '#d97706',
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#f8fafc',
                                bodyColor: '#cbd5e1',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    label: (c) => idFormatter.format(c.parsed.y) + ' unit/item'
                                }
                            }
                        },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } },
                            y: {
                                beginAtZero: true,
                                min: 0,
                                suggestedMax: 10,
                                grid: { color: gridColor },
                                border: { display: false },
                                ticks: {
                                    color: textColor,
                                    font: { size: 11 },
                                    precision: 0,
                                    maxTicksLimit: 6,
                                    callback: (v) => idFormatter.format(v)
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
