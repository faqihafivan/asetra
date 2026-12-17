<x-app-layout>
    @section('page_title', 'Checklist Stock Opname: ' . $stockOpname->opname_number)

    @php
        $locked = $stockOpname->isFinalized() || !Auth::user()->canOperate();
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Stock Opname / {{ $stockOpname->opname_number }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">
                    Audit Fisik: {{ $stockOpname->location?->name }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Tanggal: <strong>{{ $stockOpname->opname_date?->format('d M Y') }}</strong> &bull;
                    Semester: <strong>{{ $stockOpname->semester }}</strong> &bull;
                    Status: <strong class="{{ $stockOpname->isFinalized() ? 'text-emerald-600' : 'text-amber-600' }}">{{ $stockOpname->isFinalized() ? 'Final (Terkunci)' : 'Draft' }}</strong>
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('stock_opnames.index') }}" class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50">Kembali</a>
                <a href="{{ route('stock_opnames.berita-acara', $stockOpname) }}" target="_blank" class="px-4 py-2 bg-slate-900 dark:bg-sky-600 text-white rounded-xl text-xs font-semibold shadow-sm hover:bg-slate-800">
                    Cetak Berita Acara (F4 PDF)
                </a>
            </div>
        </div>

        <form action="{{ route('stock_opnames.update', $stockOpname) }}" method="POST" class="space-y-4" x-data="{ submitting: false, actionMode: 'draft' }" @submit="submitting = true">
            @csrf
            @method('PUT')
            <input type="hidden" name="action" :value="actionMode">

            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                        <thead class="bg-slate-50/80 dark:bg-slate-800/60 text-[11px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode Unit</th>
                                <th class="px-4 py-3 text-left">Barang &amp; Sumber Dana</th>
                                <th class="px-4 py-3 text-center">Kondisi Tercatat</th>
                                <th class="px-4 py-3 text-left">Keberadaan Fisik</th>
                                <th class="px-4 py-3 text-left">Kondisi Aktual</th>
                                <th class="px-4 py-3 text-left">Catatan Pemeriksaan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($stockOpname->items as $line)
                                <tr x-data="{ found: '{{ old("items.{$line->id}.found_status", $line->found_status) }}', cond: '{{ old("items.{$line->id}.actual_condition", $line->actual_condition) }}' }">
                                    <td class="px-4 py-3 font-mono text-xs font-bold text-sky-600 whitespace-nowrap">
                                        {{ $line->assetUnit?->asset_code }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-slate-900 dark:text-white">{{ $line->assetUnit?->item?->name }}</div>
                                        <div class="text-xs text-slate-400">{{ $line->assetUnit?->fundingSource?->name ?? '-' }} ({{ $line->assetUnit?->purchase_year }})</div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold text-xs">{{ $line->expected_condition }}</td>
                                    <td class="px-4 py-3">
                                        <select name="items[{{ $line->id }}][found_status]" x-model="found"
                                                @change="if(found === 'tidak_ditemukan') cond = 'HILANG'; else if(cond === 'HILANG') cond = 'B'"
                                                @disabled($locked)
                                                class="px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white disabled:opacity-60">
                                            <option value="ada">Ada / Ditemukan</option>
                                            <option value="tidak_ditemukan">Tidak Ditemukan</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <select name="items[{{ $line->id }}][actual_condition]" x-model="cond" @disabled($locked)
                                                class="px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white disabled:opacity-60">
                                            @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                                <option value="{{ $k }}">{{ $lbl }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="items[{{ $line->id }}][notes]" value="{{ old("items.{$line->id}.notes", $line->notes) }}"
                                               @disabled($locked) placeholder="Keterangan fisik..."
                                               class="w-full px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white disabled:opacity-60">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(!$locked)
                    <div class="p-5 bg-slate-50/70 dark:bg-slate-800/40 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-slate-500">
                            <strong>Finalisasi Audit</strong> akan mengunci hasil pemeriksaan dan otomatis memperbarui kondisi unit aset beserta usulan penghapusan bila ada kondisi RB/Hilang.
                        </p>
                        <div class="flex gap-2">
                            <button type="submit" @click="actionMode = 'draft'" :disabled="submitting" class="px-4 py-2 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold hover:bg-slate-50 transition">
                                Simpan Draft
                            </button>
                            <button type="submit" @click="actionMode = 'finalize'" :disabled="submitting" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                                Finalisasi &amp; Sinkronkan Kondisi Aset
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </form>
    </div>
</x-app-layout>
