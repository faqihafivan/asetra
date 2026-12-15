<x-app-layout>
    @section('page_title', 'Detail Unit Aset: ' . $assetUnit->asset_code)

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Unit Aset / {{ $assetUnit->asset_code }}</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $assetUnit->item?->name }}</h1>
                <p class="text-sm font-mono text-blue-600 dark:text-blue-400">{{ $assetUnit->asset_code }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('asset_units.label-thermal', $assetUnit) }}" target="_blank" class="px-3.5 py-2 bg-gray-800 text-white rounded-lg text-xs font-semibold uppercase hover:bg-gray-700">Cetak QR 80×40mm</a>
                @if(!$assetUnit->isBorrowed() && $assetUnit->condition !== 'HILANG')
                    <a href="{{ route('asset_mutations.create', ['unit_id' => $assetUnit->id]) }}" class="px-3.5 py-2 bg-indigo-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-indigo-700">Mutasi Ruangan</a>
                    <a href="{{ route('asset_loans.create', ['unit_id' => $assetUnit->id]) }}" class="px-3.5 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-emerald-700">Pinjamkan Alat</a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Info & QR -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 p-6 space-y-4">
                <div class="flex items-center gap-4 pb-4 border-b border-gray-100 dark:border-gray-700">
                    <img src="{{ $qrCodeDataUri }}" alt="QR Unit" class="w-24 h-24 border rounded-lg p-1 bg-white">
                    <div class="text-xs space-y-1">
                        <p class="font-bold text-sm text-gray-900 dark:text-white">{{ $assetUnit->asset_code }}</p>
                        <p class="text-gray-500">Ruangan: <strong class="text-gray-800 dark:text-gray-200">{{ $assetUnit->location?->name }}</strong></p>
                        <p class="text-gray-500">Kondisi: <strong class="text-gray-800 dark:text-gray-200">{{ \App\Models\AssetUnit::CONDITIONS[$assetUnit->condition] ?? $assetUnit->condition }}</strong></p>
                        <p class="text-gray-500">Status: <strong class="text-gray-800 dark:text-gray-200">{{ ucfirst($assetUnit->availability_status) }}</strong></p>
                    </div>
                </div>
                <dl class="text-xs space-y-2 text-gray-600 dark:text-gray-300">
                    <div class="flex justify-between"><dt>Merek / Model:</dt><dd class="font-semibold">{{ $assetUnit->item?->brand ?? '-' }} {{ $assetUnit->item?->model_type }}</dd></div>
                    <div class="flex justify-between"><dt>No. Seri Pabrik:</dt><dd class="font-semibold">{{ $assetUnit->serial_number ?: '-' }}</dd></div>
                    <div class="flex justify-between"><dt>Ukuran / Bahan:</dt><dd class="font-semibold">{{ $assetUnit->item?->size ?: '-' }} / {{ $assetUnit->item?->material ?: '-' }}</dd></div>
                    <div class="flex justify-between"><dt>Sumber Dana:</dt><dd class="font-semibold">{{ $assetUnit->fundingSource?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between"><dt>Tahun Beli:</dt><dd class="font-semibold">{{ $assetUnit->purchase_year }}</dd></div>
                    <div class="flex justify-between"><dt>Harga Perolehan:</dt><dd class="font-semibold">Rp {{ number_format($assetUnit->unit_price, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between"><dt>Dicatat Oleh:</dt><dd class="font-semibold">{{ $assetUnit->creator?->name ?? '-' }}</dd></div>
                </dl>
            </div>

            <!-- Update Condition + Camera Form -->
            <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-base font-bold text-gray-900 dark:text-white mb-4">Pembaruan Kondisi &amp; Bukti Foto Kerusakan</h2>
                <form action="{{ route('asset_units.update-condition', $assetUnit) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kondisi Baru *</label>
                            <select name="new_condition" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                                @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                    <option value="{{ $k }}" @selected(old('new_condition', $assetUnit->condition) === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Pemeriksaan *</label>
                            <input type="date" name="recorded_date" value="{{ old('recorded_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Catatan Kondisi / Kerusakan</label>
                        <textarea name="notes" rows="2" placeholder="Jelaskan kondisi fisik atau kerusakan untuk keperluan usulan penghapusan..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('notes') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Foto Bukti Kondisi (Kamera / Galeri)</label>
                        <x-camera-capture name="photo" :watermarkLabel="$assetUnit->asset_code" />
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold uppercase rounded-lg shadow-sm">
                            Simpan Perubahan Kondisi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- History Logs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-3">Riwayat Mutasi Ruangan</h3>
                <div class="space-y-3">
                    @forelse($assetUnit->mutations as $mut)
                        <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-lg text-xs flex justify-between items-center">
                            <div>
                                <p class="font-bold text-gray-900 dark:text-white">{{ $mut->fromLocation?->name }} &rarr; {{ $mut->toLocation?->name }}</p>
                                <p class="text-gray-500">{{ $mut->mutation_date?->format('d M Y') }} &bull; PJ: {{ $mut->pic_name }} &bull; BAST: {{ $mut->bast_number }}</p>
                            </div>
                            <a href="{{ route('asset_mutations.bast', $mut) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">BAST PDF</a>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada riwayat mutasi.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-base font-bold text-gray-900 dark:text-white mb-3">Riwayat Kondisi &amp; Peminjaman</h3>
                <div class="space-y-3">
                    @foreach($assetUnit->conditionLogs as $cl)
                        <div class="p-3 bg-amber-50/70 dark:bg-amber-950/20 rounded-lg text-xs">
                            <p class="font-bold text-gray-900 dark:text-white">Kondisi: {{ $cl->previous_condition }} &rarr; {{ $cl->new_condition }} ({{ $cl->recorded_date?->format('d M Y') }})</p>
                            <p class="text-gray-600 dark:text-gray-400">{{ $cl->notes ?: '-' }} &bull; Oleh: {{ $cl->creator?->name }}</p>
                        </div>
                    @endforeach
                    @foreach($assetUnit->loans as $loan)
                        <div class="p-3 bg-blue-50/70 dark:bg-blue-950/20 rounded-lg text-xs">
                            <p class="font-bold text-gray-900 dark:text-white">Pinjam ({{ $loan->loan_number }}): {{ $loan->borrower_name }}</p>
                            <p class="text-gray-600 dark:text-gray-400">{{ $loan->loan_date?->format('d M Y') }} s/d {{ $loan->due_date?->format('d M Y') }} &bull; Status: {{ ucfirst($loan->status) }}</p>
                        </div>
                    @endforeach
                    @if($assetUnit->conditionLogs->isEmpty() && $assetUnit->loans->isEmpty())
                        <p class="text-xs text-gray-400">Belum ada riwayat perubahan kondisi atau peminjaman.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
