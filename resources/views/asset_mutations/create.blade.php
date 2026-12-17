<x-app-layout>
    @section('page_title', 'Buat Mutasi Aset Ruangan')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Mutasi / Baru</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Mutasi Pemindahan Unit Aset Antar-Ruangan</h1>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('asset_mutations.store') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal Mutasi *</label>
                        <input type="date" name="mutation_date" value="{{ old('mutation_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Ruangan Tujuan *</label>
                        <select name="to_location_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">-- Pilih Ruangan Tujuan --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('to_location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Penerima / Penanggung Jawab Tujuan *</label>
                    <input type="text" name="pic_name" value="{{ old('pic_name') }}" placeholder="Contoh: Kepala Bengkel Listrik" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">Cari &amp; Pilih Unit Aset (Status Tersedia) *</label>
                    <x-unit-picker name="asset_unit_ids[]" :locations="$locations" :initialUnits="$initialSelectedUnits" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Alasan / Keterangan Mutasi</label>
                    <textarea name="reason" rows="2" placeholder="Contoh: Penempatan peralatan praktikum semester ganjil..." class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">{{ old('reason') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <a href="{{ route('asset_mutations.index') }}" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                        <span x-text="submitting ? 'Memproses Mutasi...' : 'Proses Mutasi & Update KIR'">Proses Mutasi &amp; Update KIR</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
