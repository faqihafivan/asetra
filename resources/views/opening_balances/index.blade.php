<x-app-layout>
    @section('page_title', 'Saldo Awal & Import Aset Lama')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Saldo Awal Eksisting (2012–2025)</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Input Saldo Awal &amp; Import Excel Aset Lama</h1>
            </div>
            <a href="{{ route('opening_balances.template') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-slate-800 border border-emerald-300 dark:border-emerald-700 hover:bg-emerald-50 text-emerald-700 dark:text-emerald-300 rounded-xl text-xs font-semibold shadow-sm transition">
                Unduh Template Excel Saldo Awal
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Manual Quick Input -->
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6">
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Input Cepat Saldo Awal per Ruangan</h2>
                <form action="{{ route('opening_balances.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Barang Aset (Katalog) *</label>
                            <select name="item_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">-- Pilih Barang Aset --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>{{ $item->code }} — {{ $item->display_label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Ruangan Penempatan Saat Ini *</label>
                            <select name="location_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">-- Pilih Ruangan --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Sumber Dana</label>
                            <select name="funding_source_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                                <option value="">-- Opsional --</option>
                                @foreach($fundingSources as $fs)
                                    <option value="{{ $fs->id }}" @selected(old('funding_source_id') == $fs->id)>{{ $fs->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tahun Beli *</label>
                                <input type="number" name="purchase_year" value="{{ old('purchase_year', 2024) }}" min="1990" max="{{ date('Y') }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Jumlah Unit *</label>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="500" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" name="unit_price" value="{{ old('unit_price', 0) }}" min="0" step="100" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kondisi Saat Ini *</label>
                            <select name="condition" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                                @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                    <option value="{{ $k }}" @selected(old('condition', 'B') === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Awalan No. Seri (Opsional)</label>
                            <input type="text" name="serial_number" value="{{ old('serial_number') }}" placeholder="Contoh: SN-2024" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                            <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Data KIR lama tahun 2024" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Foto Kondisi Fisik (Opsional)</label>
                        <x-camera-capture name="photo" watermarkLabel="SALDO AWAL ASET" />
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" :disabled="submitting" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 disabled:opacity-60 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition">
                            <span x-text="submitting ? 'Memproses Unit...' : 'Generate Unit Saldo Awal'">Generate Unit Saldo Awal</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Excel Import -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6 space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Import Massal via Excel (.xlsx)</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Gunakan fitur ini untuk memindahkan ratusan baris aset eksisting dari file Excel KIR lama sekolah (2012–2025) tanpa merusak laporan pengadaan tahun berjalan.
                </p>
                <form action="{{ route('opening_balances.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ importing: false }" @submit="importing = true">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pilih File Excel *</label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-sky-50 file:text-sky-700 file:font-semibold">
                    </div>
                    <button type="submit" :disabled="importing" class="w-full py-2.5 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition">
                        <span x-text="importing ? 'Mengimpor Excel...' : 'Mulai Import Excel'">Mulai Import Excel</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Recent Initial Balance Units -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800">
                <h3 class="font-bold text-slate-900 dark:text-white">Unit Saldo Awal Terbaru</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Kode Unit</th>
                            <th class="px-4 py-3 text-left">Barang</th>
                            <th class="px-4 py-3 text-left">Ruangan</th>
                            <th class="px-4 py-3 text-left">Tahun &amp; Dana</th>
                            <th class="px-4 py-3 text-center">Kondisi</th>
                            <th class="px-4 py-3 text-left">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($recentInitialUnits as $unit)
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs font-bold text-blue-600">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="hover:underline">{{ $unit->asset_code }}</a>
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white">{{ $unit->item?->name }}</td>
                                <td class="px-4 py-3">{{ $unit->location?->name }}</td>
                                <td class="px-4 py-3 text-xs">{{ $unit->purchase_year }} &bull; {{ $unit->fundingSource?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-center font-bold">{{ $unit->condition }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $unit->creator?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><x-empty-state title="Belum ada unit saldo awal" description="Tambahkan saldo awal aset lama secara manual atau melalui import Excel." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($recentInitialUnits->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $recentInitialUnits->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
