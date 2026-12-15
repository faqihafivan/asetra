<x-app-layout>
    @section('page_title', 'Catat Barang Keluar (ATK & Bahan Praktik)')

    <div class="max-w-xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Transaksi / Barang Keluar / Baru</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Catat Pengambilan ATK &amp; Bahan Praktik</h1>
            <p class="text-xs text-gray-500 mt-1">Khusus barang habis pakai. Untuk memindahkan Aset Ber-KIR, gunakan menu Mutasi Aset atau Peminjaman Alat.</p>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700"
             x-data="{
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
            <form action="{{ route('item_exits.store') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="date" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Pengeluaran *</label>
                        <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="semester" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Periode Semester *</label>
                        <input type="text" name="semester" id="semester" value="{{ old('semester', $activeSemester) }}" placeholder="Contoh: Ganjil 2026/2027" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="item_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pilih Barang (ATK / Bahan Praktik) *</label>
                    <select name="item_id" id="item_id" x-model="selectedItemId" required class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Pilih Barang...</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->display_label }} [{{ strtoupper(str_replace('_', ' ', $item->item_type)) }}] ({{ $item->code }})</option>
                        @endforeach
                    </select>

                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800 rounded-lg flex items-center justify-between text-xs">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Stok Tersedia:</span>
                        <span class="font-bold text-blue-600 dark:text-blue-400" x-text="getCurrentStock()"></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Jumlah Keluar *</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" :max="getMaxQty()" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kelas / Bengkel / Lab Tujuan *</label>
                        <select name="location_id" id="location_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Pilih Ruangan / Kelas...</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="pic" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Pengambil / Penanggung Jawab (PIC) *</label>
                    <input type="text" name="pic" id="pic" value="{{ old('pic') }}" placeholder="Nama Siswa Perwakilan Kelas / Guru Praktik" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan / Catatan</label>
                    <textarea name="description" id="description" rows="2" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('item_exits.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold uppercase text-gray-700">Batal</a>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                        Simpan Barang Keluar
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
