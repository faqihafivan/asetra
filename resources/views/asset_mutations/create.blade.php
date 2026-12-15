<x-app-layout>
    @section('page_title', 'Buat Mutasi Aset Ruangan')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Mutasi / Baru</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Mutasi Pemindahan Unit Aset Antar-Ruangan</h1>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('asset_mutations.store') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Mutasi *</label>
                        <input type="date" name="mutation_date" value="{{ old('mutation_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Ruangan Tujuan *</label>
                        <select name="to_location_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">-- Pilih Ruangan Tujuan --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('to_location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Penerima / Penanggung Jawab Tujuan *</label>
                    <input type="text" name="pic_name" value="{{ old('pic_name') }}" placeholder="Contoh: Kepala Bengkel Listrik" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-2">Pilih Unit Aset (Hanya unit berstatus Tersedia) *</label>
                    <div class="max-h-72 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded-xl divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($units as $unit)
                            <label class="flex flex-wrap sm:flex-nowrap items-center gap-2 sm:gap-3 p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer text-xs">
                                <input type="checkbox" name="asset_unit_ids[]" value="{{ $unit->id }}"
                                       @checked(in_array($unit->id, (array) old('asset_unit_ids', $selectedUnitId ? [$selectedUnitId] : [])))
                                       class="rounded border-slate-300 text-sky-600">
                                <span class="font-mono font-bold text-sky-600">{{ $unit->asset_code }}</span>
                                <span class="font-semibold text-slate-900 dark:text-white flex-1 min-w-[140px]">{{ $unit->item?->name }}</span>
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">{{ $unit->location?->name }}</span>
                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">{{ $unit->condition }}</span>
                            </label>
                        @empty
                            <p class="p-4 text-center text-xs text-gray-400">Tidak ada unit aset tersedia untuk dimutasi.</p>
                        @endforelse
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Alasan / Keterangan Mutasi</label>
                    <textarea name="reason" rows="2" placeholder="Contoh: Penempatan peralatan praktikum semester ganjil..." class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('reason') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <a href="{{ route('asset_mutations.index') }}" class="px-4 py-2 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-semibold uppercase text-slate-700 dark:text-slate-300">Batal</a>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-sky-600 hover:bg-sky-700 disabled:opacity-60 text-white rounded-xl text-xs font-semibold uppercase shadow-sm transition">
                        <span x-text="submitting ? 'Memproses Mutasi...' : 'Proses Mutasi & Update KIR'">Proses Mutasi &amp; Update KIR</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
