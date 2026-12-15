<x-app-layout>
    @section('page_title', 'Laporan & Ekspor Multi-Filter')

    @php
        $archiveSemester = request('semester') ?: $activeSemester;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Pelaporan Per Semester &amp; Sumber Dana / Siap Arsip Synology Drive</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ \App\Http\Controllers\ReportController::REPORT_TYPES[$type] ?? 'Laporan ASETRA' }}</h1>
            </div>
            <div class="flex flex-wrap gap-2" x-data="{ archiving: false }">
                <a href="{{ route('reports.archive.semester', ['semester' => $archiveSemester]) }}"
                   @click="archiving = true; setTimeout(() => archiving = false, 4500)"
                   class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition inline-flex items-center gap-1.5">
                    <span x-text="archiving ? 'Menyiapkan Arsip ZIP...' : 'Unduh Paket Arsip Semester (ZIP — Siap Synology Drive)'">Unduh Paket Arsip Semester (ZIP — Siap Synology Drive)</span>
                </a>
                <a href="{{ route('reports.export.pdf', request()->query()) }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition">
                    Ekspor PDF
                </a>
                <a href="{{ route('reports.export.excel', request()->query()) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition">
                    Ekspor Excel (.XLSX)
                </a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2">
            @foreach(\App\Http\Controllers\ReportController::REPORT_TYPES as $key => $label)
                <a href="{{ route('reports.index', array_filter(['type' => $key, 'semester' => request('semester')])) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold transition {{ $type === $key ? 'bg-blue-600 text-white shadow' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Filters -->
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="hidden" name="type" value="{{ $type }}">

                @if(in_array($type, ['assets', 'disposals', 'procurement', 'atk_semester', 'bahan_praktik', 'mutations', 'loans'], true))
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Semester</label>
                        <select name="semester" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Semua Periode</option>
                            @foreach($availableSemesters as $semOption)
                                <option value="{{ $semOption }}" @selected(request('semester') === $semOption)>
                                    {{ $semOption }}{{ $semOption === $activeSemester ? ' (Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if(in_array($type, ['assets', 'disposals', 'atk_semester', 'bahan_praktik', 'mutations', 'stock'], true))
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Ruangan / Kelas</label>
                        <select name="location_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Semua Ruangan / Kelas</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if(in_array($type, ['assets', 'disposals', 'procurement', 'atk_semester', 'bahan_praktik', 'mutations', 'loans'], true))
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Sumber Dana</label>
                        <select name="funding_source_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Semua Sumber Dana</option>
                            @foreach($fundingSources as $fs)
                                <option value="{{ $fs->id }}" @selected(request('funding_source_id') == $fs->id)>{{ $fs->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if($type === 'assets')
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Kondisi</label>
                        <select name="condition" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Semua Kondisi</option>
                            @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                <option value="{{ $k }}" @selected(request('condition') === $k)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Tahun Beli</label>
                        <input type="number" name="purchase_year" value="{{ request('purchase_year') }}" placeholder="mis. 2026" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                @endif

                @if(in_array($type, ['procurement', 'atk_semester', 'bahan_praktik', 'mutations', 'loans'], true))
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-500 uppercase mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                @endif

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Terapkan</button>
                    <a href="{{ route('reports.index', ['type' => $type]) }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600">Reset</a>
                </div>
            </form>
        </div>

        <!-- Data Table -->
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            @if($type === 'atk_semester' && $data->whereNotNull('interval_days')->isNotEmpty())
                @php
                    $avgDays = round($data->whereNotNull('interval_days')->avg('interval_days'), 1);
                @endphp
                <div class="px-5 py-3 bg-blue-50 dark:bg-blue-950/30 border-b border-blue-100 dark:border-blue-900 text-xs text-blue-800 dark:text-blue-300">
                    Rata-rata ketahanan / interval pengambilan ulang ATK pada filter ini: <strong>{{ $avgDays }} hari</strong>.
                </div>
            @endif

            <div class="overflow-x-auto">
                @if($type === 'procurement')
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3 text-left">No. Pengadaan &amp; Nota</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Supplier</th>
                                <th class="px-4 py-3 text-left">Rincian Barang &amp; Sumber Dana</th>
                                <th class="px-4 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($data as $p)
                                <tr>
                                    <td class="px-4 py-3"><div class="font-bold">{{ $p->number }}</div><div class="text-xs text-gray-400">{{ $p->invoice_number }}</div></td>
                                    <td class="px-4 py-3">{{ $p->date }}</td>
                                    <td class="px-4 py-3">{{ $p->supplier?->name }}</td>
                                    <td class="px-4 py-3 text-xs">
                                        @foreach($p->items as $pi)
                                            <div>&bull; {{ $pi->item?->name }} ({{ $pi->quantity }}) — <strong>{{ $pi->fundingSource?->name ?? '-' }}</strong></div>
                                        @endforeach
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold tabular-nums">Rp {{ number_format($p->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @elseif($type === 'stock')
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Nama Barang</th>
                                <th class="px-4 py-3 text-left">Tipe</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-right">Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($data as $it)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $it->code }}</td>
                                    <td class="px-4 py-3 font-semibold">{{ $it->name }}</td>
                                    <td class="px-4 py-3 text-xs">{{ $it->item_type }}</td>
                                    <td class="px-4 py-3">{{ $it->category?->name }}</td>
                                    <td class="px-4 py-3 text-right font-bold">{{ $it->stock }} {{ $it->unit }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Tidak ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @else
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                            <tr>
                                @if($type === 'assets' || $type === 'disposals')
                                    <th class="px-4 py-3 text-left">Kode Unit</th><th class="px-4 py-3 text-left">Barang</th><th class="px-4 py-3 text-left">Ruangan</th><th class="px-4 py-3 text-left">Sumber Dana</th><th class="px-4 py-3 text-right">Harga</th><th class="px-4 py-3 text-center">Kondisi</th>
                                @elseif($type === 'atk_semester')
                                    <th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Semester</th><th class="px-4 py-3 text-left">Kelas / Ruangan</th><th class="px-4 py-3 text-left">Barang ATK</th><th class="px-4 py-3 text-left">Sumber Dana</th><th class="px-4 py-3 text-center">Qty</th><th class="px-4 py-3 text-center">Ketahanan</th><th class="px-4 py-3 text-left">Pengambil</th>
                                @elseif($type === 'bahan_praktik')
                                    <th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Bengkel / Lab</th><th class="px-4 py-3 text-left">Bahan Praktik</th><th class="px-4 py-3 text-left">Sumber Dana</th><th class="px-4 py-3 text-center">Qty</th><th class="px-4 py-3 text-left">PIC</th>
                                @elseif($type === 'mutations')
                                    <th class="px-4 py-3 text-left">No. BAST</th><th class="px-4 py-3 text-left">Tanggal</th><th class="px-4 py-3 text-left">Unit</th><th class="px-4 py-3 text-left">Sumber Dana</th><th class="px-4 py-3 text-left">Dari &rarr; Ke</th><th class="px-4 py-3 text-left">Penerima</th>
                                @else
                                    <th class="px-4 py-3 text-left">No. Pinjam</th><th class="px-4 py-3 text-left">Unit</th><th class="px-4 py-3 text-left">Sumber Dana</th><th class="px-4 py-3 text-left">Peminjam</th><th class="px-4 py-3 text-left">Tgl Pinjam / Batas</th><th class="px-4 py-3 text-center">Status</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($data as $row)
                                <tr>
                                    @if($type === 'assets' || $type === 'disposals')
                                        <td class="px-4 py-3 font-mono text-xs font-bold text-blue-600"><a href="{{ route('asset_units.show', $row) }}">{{ $row->asset_code }}</a></td>
                                        <td class="px-4 py-3 font-semibold">{{ $row->item?->name }}</td>
                                        <td class="px-4 py-3">{{ $row->location?->name }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->fundingSource?->name ?? '-' }} ({{ $row->purchase_year }})</td>
                                        <td class="px-4 py-3 text-right tabular-nums">Rp {{ number_format($row->unit_price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 text-center font-bold">{{ $row->condition }}</td>
                                    @elseif($type === 'atk_semester')
                                        <td class="px-4 py-3">{{ $row->date }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->semester }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $row->location?->name ?? $row->destination }}</td>
                                        <td class="px-4 py-3">{{ $row->item?->name }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold">{{ $row->resolved_funding_source ?? 'Tidak Tercatat' }}</td>
                                        <td class="px-4 py-3 text-center font-bold">{{ $row->quantity }} {{ $row->item?->unit }}</td>
                                        <td class="px-4 py-3 text-center text-xs font-semibold text-blue-600">{{ $row->interval_days !== null ? $row->interval_days . ' hari' : 'Awal' }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->pic }}</td>
                                    @elseif($type === 'bahan_praktik')
                                        <td class="px-4 py-3">{{ $row->date }}</td>
                                        <td class="px-4 py-3 font-semibold">{{ $row->location?->name ?? $row->destination }}</td>
                                        <td class="px-4 py-3">{{ $row->item?->name }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold">{{ $row->resolved_funding_source ?? 'Tidak Tercatat' }}</td>
                                        <td class="px-4 py-3 text-center font-bold">{{ $row->quantity }} {{ $row->item?->unit }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->pic }}</td>
                                    @elseif($type === 'mutations')
                                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $row->bast_number }}</td>
                                        <td class="px-4 py-3">{{ $row->mutation_date?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3">{{ $row->assetUnit?->asset_code }} — {{ $row->assetUnit?->item?->name }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold">{{ $row->assetUnit?->fundingSource?->name ?? '-' }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->fromLocation?->name }} &rarr; {{ $row->toLocation?->name }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->pic_name }}</td>
                                    @else
                                        <td class="px-4 py-3 font-mono text-xs font-bold">{{ $row->loan_number }}</td>
                                        <td class="px-4 py-3">{{ $row->assetUnit?->asset_code }} — {{ $row->assetUnit?->item?->name }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold">{{ $row->assetUnit?->fundingSource?->name ?? '-' }}</td>
                                        <td class="px-4 py-3">{{ $row->borrower_name }}</td>
                                        <td class="px-4 py-3 text-xs">{{ $row->loan_date?->format('d/m/Y') }} s/d {{ $row->due_date?->format('d/m/Y') }}</td>
                                        <td class="px-4 py-3 text-center">{{ ucfirst($row->status) }} {{ $row->condition_after ? "({$row->condition_after})" : '' }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Tidak ada data pada filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        @if(isset($fundingSummary) && $fundingSummary->isNotEmpty())
            <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wide">Rekapitulasi Total per Sumber Dana</h2>
                    @if(request('semester'))
                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Semester: {{ request('semester') }}</span>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Sumber Dana</th>
                                <th class="px-4 py-3 text-center">Jumlah Data / Item</th>
                                <th class="px-4 py-3 text-center">Total Kuantitas / Unit</th>
                                <th class="px-4 py-3 text-right">Total Nilai Perolehan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($fundingSummary as $fsRow)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $fsRow['name'] }}</td>
                                    <td class="px-4 py-3 text-center tabular-nums">{{ $fsRow['rows_count'] }}</td>
                                    <td class="px-4 py-3 text-center tabular-nums font-semibold">{{ $fsRow['total_qty'] }}</td>
                                    <td class="px-4 py-3 text-right tabular-nums font-bold text-blue-600 dark:text-blue-400">
                                        Rp {{ number_format($fsRow['total_value'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
