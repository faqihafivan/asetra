<x-app-layout>
    @section('page_title', 'Catat Pengadaan Baru')

    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Transaksi / Pengadaan / Baru</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Catat Pengadaan Barang &amp; Dokumentasi Kamera</h1>
        </div>

        <form action="{{ route('procurements.store') }}" method="POST" enctype="multipart/form-data"
              @submit="submitting = true"
              x-data="{
                  submitting: false,
                  rows: [
                      { item_id: '', funding_source_id: '', initial_location_id: '{{ $locations->firstWhere('room_type', 'gudang')?->id ?? $locations->first()?->id }}', quantity: 1, unit_price: 0, serial_number_prefix: '' }
                  ],
                  itemsList: {{ $items->toJson() }},
                  defaultLoc: '{{ $locations->firstWhere('room_type', 'gudang')?->id ?? $locations->first()?->id }}',
                  addRow() {
                      this.rows.push({ item_id: '', funding_source_id: '', initial_location_id: this.defaultLoc, quantity: 1, unit_price: 0, serial_number_prefix: '' });
                  },
                  removeRow(index) {
                      if (this.rows.length !== 1) this.rows.splice(index, 1);
                  },
                  isAssetRow(itemId) {
                      const found = this.itemsList.find(i => i.id == itemId);
                      return found && found.item_type === 'aset';
                  },
                  getSubtotal(row) {
                      return (parseInt(row.quantity) || 0) * (parseFloat(row.unit_price) || 0);
                  },
                  getTotal() {
                      return this.rows.reduce((sum, r) => sum + this.getSubtotal(r), 0);
                  },
                  formatCurrency(val) {
                      return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                  }
              }"
              class="space-y-6">
            @csrf

            <!-- HEADER INFO -->
            <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
                <h2 class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase border-b border-slate-100 dark:border-slate-800 pb-2.5 mb-4">Informasi Nota / Pengadaan</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="date" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Tanggal Pengadaan *</label>
                        <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>

                    <div>
                        <label for="invoice_number" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Nomor Nota / Kwitansi *</label>
                        <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" placeholder="Contoh: INV/2026/07/0012" required class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>

                    <div>
                        <label for="supplier_id" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Supplier *</label>
                        <select name="supplier_id" id="supplier_id" required class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="description" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1">Catatan Tambahan</label>
                        <textarea name="description" id="description" rows="2" placeholder="Catatan opsional mengenai pembelian ini..." class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2 px-3 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Foto Nota / Bukti Pembelian (Wajib, Bisa Multi-Foto via Kamera/Galeri) *</label>
                        <x-camera-capture name="invoice_photos[]" :multiple="true" :required="true" watermarkLabel="NOTA PENGADAAN" />
                        @error('invoice_photos')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        @error('invoice_photos.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- DYNAMIC ITEMS -->
            <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-2.5 mb-4">
                    <div>
                        <h2 class="text-xs font-bold tracking-wider text-slate-500 dark:text-slate-400 uppercase">Daftar Barang Belanjaan (Sumber Dana &amp; Lokasi per Barang)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Barang bertipe <strong>Aset Ber-KIR</strong> otomatis menghasilkan kode unik per fisik unit.</p>
                    </div>
                    <button type="button" @click="addRow()" class="inline-flex items-center px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 rounded-xl text-xs font-semibold transition">
                        + Tambah Baris
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(row, index) in rows" :key="index">
                        <div class="p-4 border border-slate-200 dark:border-slate-800 rounded-2xl bg-slate-50/70 dark:bg-slate-800/30 space-y-3">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                                <div class="md:col-span-4">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Barang *</label>
                                    <select :name="'items[' + index + '][item_id]'" x-model="row.item_id" required class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="">Pilih Barang...</option>
                                        <template x-for="item in itemsList" :key="item.id">
                                            <option :value="item.id" x-text="(item.display_label || item.name) + ' [' + item.item_type.toUpperCase() + '] (' + item.unit + ')'"></option>
                                        </template>
                                    </select>
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Sumber Dana *</label>
                                    <select :name="'items[' + index + '][funding_source_id]'" x-model="row.funding_source_id" required class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        <option value="">Pilih Sumber Dana...</option>
                                        @foreach($fundingSources as $fs)
                                            <option value="{{ $fs->id }}">{{ $fs->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Ruangan Penempatan Awal</label>
                                    <select :name="'items[' + index + '][initial_location_id]'" x-model="row.initial_location_id" class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        @foreach($locations as $loc)
                                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="md:col-span-2 flex justify-end">
                                    <button type="button" @click="removeRow(index)" :disabled="rows.length === 1" class="px-3 py-2 text-xs text-rose-600 hover:bg-rose-50 rounded-lg font-semibold disabled:opacity-40">
                                        Hapus Baris
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Jumlah *</label>
                                    <input type="number" :name="'items[' + index + '][quantity]'" x-model.number="row.quantity" min="1" required class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Harga Satuan (Rp) *</label>
                                    <input type="number" :name="'items[' + index + '][unit_price]'" x-model.number="row.unit_price" min="0" required class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div class="md:col-span-3" x-show="isAssetRow(row.item_id)">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Awalan No. Seri (Opsional)</label>
                                    <input type="text" :name="'items[' + index + '][serial_number_prefix]'" x-model="row.serial_number_prefix" placeholder="Misal: SN-2026" class="block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                </div>
                                <div class="md:col-span-2">
                                    <span class="block text-xs text-gray-500">Subtotal</span>
                                    <span class="text-sm font-bold text-gray-900 dark:text-white" x-text="formatCurrency(getSubtotal(row))"></span>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1">Foto Barang (Kamera/Galeri)</label>
                                    <input type="file" :name="'items[' + index + '][photo]'" accept="image/*" capture="environment" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <div>
                        <span class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Total Belanja Nota</span>
                        <div class="text-2xl font-extrabold text-sky-600 dark:text-sky-400 tabular-nums" x-text="formatCurrency(getTotal())"></div>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('procurements.index') }}" class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition">Batal</a>
                        <button type="submit" :disabled="submitting" class="px-6 py-2.5 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                            <span x-text="submitting ? 'Menyimpan & Generate Unit...' : 'Simpan Pengadaan & Generate Kode Unit'">Simpan Pengadaan &amp; Generate Kode Unit</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
