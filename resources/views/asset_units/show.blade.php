<x-app-layout>
    @section('page_title', 'Detail Unit Aset: ' . $assetUnit->asset_code)

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Unit Aset / {{ $assetUnit->asset_code }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">{{ $assetUnit->item?->name }}</h1>
                <p class="text-sm font-mono text-sky-600 dark:text-sky-400 mt-0.5">{{ $assetUnit->asset_code }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('asset_units.label-thermal', $assetUnit) }}" target="_blank" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold hover:bg-slate-50 shadow-sm transition">Stiker QR 80×40mm (Opsional)</a>
                @if(!$assetUnit->isBorrowed() && $assetUnit->condition !== 'HILANG')
                    <a href="{{ route('asset_mutations.create', ['unit_id' => $assetUnit->id]) }}" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 rounded-xl text-xs font-semibold hover:bg-slate-50 shadow-sm transition">Mutasi Ruangan</a>
                    <a href="{{ route('asset_loans.create', ['unit_id' => $assetUnit->id]) }}" class="px-4 py-2 bg-slate-900 dark:bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-slate-800 dark:hover:bg-sky-500 shadow-sm transition">Pinjamkan Alat</a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Info & QR -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6 space-y-4">
                <div class="flex items-center gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                    <img src="{{ $qrCodeDataUri }}" alt="QR Unit" class="w-24 h-24 border border-slate-200 rounded-xl p-1 bg-white">
                    <div class="text-xs space-y-1">
                        <p class="font-bold text-sm text-slate-900 dark:text-white">{{ $assetUnit->asset_code }}</p>
                        <p class="text-slate-500">Ruangan: <strong class="text-slate-800 dark:text-slate-200">{{ $assetUnit->location?->name }}</strong></p>
                        <p class="text-slate-500">Kondisi: <strong class="text-slate-800 dark:text-slate-200">{{ \App\Models\AssetUnit::CONDITIONS[$assetUnit->condition] ?? $assetUnit->condition }}</strong></p>
                        <p class="text-slate-500">Status: <strong class="text-slate-800 dark:text-slate-200">{{ ucfirst($assetUnit->availability_status) }}</strong></p>
                    </div>
                </div>
                <dl class="text-xs space-y-2 text-slate-600 dark:text-slate-300">
                    <div class="flex justify-between gap-2"><dt>Merek / Model:</dt><dd class="font-semibold text-right">{{ $assetUnit->item?->brand ?? '-' }} {{ $assetUnit->item?->model_type }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>No. Seri Pabrik:</dt><dd class="font-semibold text-right">{{ $assetUnit->serial_number ?: '-' }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>Ukuran / Bahan:</dt><dd class="font-semibold text-right">{{ $assetUnit->item?->size ?: '-' }} / {{ $assetUnit->item?->material ?: '-' }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>Sumber Dana:</dt><dd class="font-semibold text-right">{{ $assetUnit->fundingSource?->name ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>Tahun Beli:</dt><dd class="font-semibold text-right tabular-nums">{{ $assetUnit->purchase_year }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>Harga Perolehan:</dt><dd class="font-semibold text-right tabular-nums">Rp {{ number_format($assetUnit->unit_price, 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-2"><dt>Dicatat Oleh:</dt><dd class="font-semibold text-right">{{ $assetUnit->creator?->name ?? '-' }}</dd></div>
                </dl>
            </div>

            <!-- Update Condition + Camera Form -->
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6">
                <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Pembaruan Kondisi &amp; Bukti Foto Kerusakan</h2>
                <form action="{{ route('asset_units.update-condition', $assetUnit) }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kondisi Baru *</label>
                            <select name="new_condition" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                                @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                    <option value="{{ $k }}" @selected(old('new_condition', $assetUnit->condition) === $k)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal Pemeriksaan *</label>
                            <input type="date" name="recorded_date" value="{{ old('recorded_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Catatan Kondisi / Kerusakan</label>
                        <textarea name="notes" rows="2" placeholder="Jelaskan kondisi fisik atau kerusakan untuk keperluan usulan penghapusan..." class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">{{ old('notes') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Foto Bukti Kondisi (Kamera / Galeri)</label>
                        <x-camera-capture name="photo" :watermarkLabel="$assetUnit->asset_code" />
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" :disabled="submitting" class="px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                            <span x-text="submitting ? 'Menyimpan...' : 'Simpan Perubahan Kondisi'">Simpan Perubahan Kondisi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- History Logs -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6">
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-3">Riwayat Mutasi Ruangan</h3>
                <div class="space-y-3">
                    @forelse($assetUnit->mutations as $mut)
                        <div class="p-3 bg-slate-50 dark:bg-slate-800/40 rounded-xl text-xs flex justify-between items-center border border-slate-100 dark:border-slate-800">
                            <div>
                                <p class="font-bold text-slate-900 dark:text-white">{{ $mut->fromLocation?->name }} &rarr; {{ $mut->toLocation?->name }}</p>
                                <p class="text-slate-500">{{ $mut->mutation_date?->format('d M Y') }} &bull; PJ: {{ $mut->pic_name }} &bull; BAST: {{ $mut->bast_number }}</p>
                            </div>
                            <a href="{{ route('asset_mutations.bast', $mut) }}" target="_blank" class="text-sky-600 hover:underline font-semibold">BAST PDF</a>
                        </div>
                    @empty
                        <x-empty-state title="Belum ada riwayat mutasi" description="Unit ini masih berada di ruangan penempatan awal." />
                    @endforelse
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-6">
                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-3">Riwayat Kondisi &amp; Peminjaman</h3>
                <div class="space-y-3">
                    @foreach($assetUnit->conditionLogs as $cl)
                        <div class="p-3 bg-amber-50/70 dark:bg-amber-950/20 rounded-xl text-xs border border-amber-200/50 dark:border-amber-900">
                            <p class="font-bold text-slate-900 dark:text-white">Kondisi: {{ $cl->previous_condition }} &rarr; {{ $cl->new_condition }} ({{ $cl->recorded_date?->format('d M Y') }})</p>
                            <p class="text-slate-600 dark:text-slate-400">{{ $cl->notes ?: '-' }} &bull; Oleh: {{ $cl->creator?->name }}</p>
                        </div>
                    @endforeach
                    @foreach($assetUnit->loans as $loan)
                        <div class="p-3 bg-sky-50/70 dark:bg-sky-950/20 rounded-xl text-xs border border-sky-200/50 dark:border-sky-900">
                            <p class="font-bold text-slate-900 dark:text-white">Pinjam ({{ $loan->loan_number }}): {{ $loan->borrower_name }}</p>
                            <p class="text-slate-600 dark:text-slate-400">{{ $loan->loan_date?->format('d M Y') }} s/d {{ $loan->due_date?->format('d M Y') }} &bull; Status: {{ ucfirst($loan->status) }}</p>
                        </div>
                    @endforeach
                    @if($assetUnit->conditionLogs->isEmpty() && $assetUnit->loans->isEmpty())
                        <x-empty-state title="Belum ada riwayat kondisi & peminjaman" description="Pembaruan kondisi atau transaksi pinjam-pakai akan tercatat otomatis di sini." />
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
