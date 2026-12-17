<x-app-layout>
    @section('page_title', 'Catat Barang Keluar (ATK & Bahan Praktik)')

    <div class="max-w-xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Transaksi / Barang Keluar / Baru</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Catat Pengambilan ATK &amp; Bahan Praktik</h1>
            <p class="text-xs text-slate-500 mt-1">Khusus barang habis pakai. Untuk memindahkan Aset Ber-KIR, gunakan menu Mutasi Aset atau Peminjaman Alat.</p>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800"
             x-data="{
                 submitting: false,
                 selectedItemId: '{{ old('item_id') }}',
                 itemsList: {{ $items->toJson() }},
                 getCurrentStock() {
                     const selected = this.itemsList.find(i => i.id == this.selectedItemId);
                     return selected ? selected.stock + ' ' + selected.unit + ' (' + selected.item_type.toUpperCase() + ')' : 'Pilih barang terlebih dahulu';
                 },
                 getMaxQty() {
                     const selected = this.itemsList.find(i => i.id == this.selectedItemId);
                     return selected ? selected.stock : 999999;
                 }
             }">
            <form action="{{ route('item_exits.store') }}" method="POST" class="space-y-5" @submit="submitting = true">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="date" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Tanggal Pengeluaran *</label>
                        <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>

                    <div>
                        <label for="semester" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Periode Semester *</label>
                        <input type="text" name="semester" id="semester" value="{{ old('semester', $activeSemester) }}" placeholder="Contoh: Ganjil 2026/2027" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="item_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-200">Pilih Barang (ATK / Bahan Praktik) *</label>
                    <select name="item_id" id="item_id" x-model="selectedItemId" required class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">Pilih Barang...</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->display_label }} [{{ strtoupper(str_replace('_', ' ', $item->item_type)) }}] ({{ $item->code }})</option>
                        @endforeach
                    </select>

                    <div class="p-3 bg-sky-50 dark:bg-sky-950/30 border border-sky-100 dark:border-sky-900 rounded-xl flex items-center justify-between text-xs">
                        <span class="text-slate-500 dark:text-slate-400 font-medium">Stok Tersedia:</span>
                        <span class="font-bold text-sky-700 dark:text-sky-400 tabular-nums" x-text="getCurrentStock()"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="quantity" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Jumlah Keluar *</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" :max="getMaxQty()" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label for="location_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Kelas / Bengkel / Lab Tujuan *</label>
                        <select name="location_id" id="location_id" required class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Pilih Ruangan / Kelas...</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="pic" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Nama Pengambil / Penanggung Jawab (PIC) *</label>
                    <input type="text" name="pic" id="pic" value="{{ old('pic') }}" placeholder="Nama Siswa Perwakilan Kelas / Guru Praktik" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Keterangan / Catatan</label>
                    <textarea name="description" id="description" rows="2" class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <a href="{{ route('item_exits.index') }}" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Barang Keluar'">Simpan Barang Keluar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
