<x-app-layout>
    @section('page_title', 'Catat Pengadaan Baru')

    <div class="max-w-6xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Transaksi / Pengadaan / Baru</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Catat Pengadaan Barang &amp; Dokumentasi Kamera</h1>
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
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase border-b border-gray-100 dark:border-gray-700 pb-2 mb-4">Informasi Nota / Pengadaan</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label for="date" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tanggal Pengadaan *</label>
                        <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="invoice_number" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nomor Nota / Kwitansi *</label>
                        <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number') }}" placeholder="Contoh: INV/2026/07/0012" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="supplier_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Supplier *</label>
                        <select name="supplier_id" id="supplier_id" required class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">Pilih Supplier</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" @selected(old('supplier_id') == $sup->id)>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Catatan Tambahan</label>
                        <textarea name="description" id="description" rows="2" placeholder="Catatan opsional mengenai pembelian ini..." class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Foto Nota / Bukti Pembelian (Wajib, Bisa Multi-Foto via Kamera/Galeri) *</label>
                        <x-camera-capture name="invoice_photos[]" :multiple="true" :required="true" watermarkLabel="NOTA PENGADAAN" />
                        @error('invoice_photos')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        @error('invoice_photos.*')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- DYNAMIC ITEMS -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-2 mb-4">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase">Daftar Barang Belanjaan (Sumber Dana &amp; Lokasi per Barang)</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Barang bertipe <strong>Aset Ber-KIR</strong> otomatis menghasilkan kode unik per fisik unit.</p>
                    </div>
                    <button type="button" @click="addRow()" class="inline-flex items-center px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg text-xs font-bold transition">
                        + Tambah Baris
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(row, index) in rows" :key="index">
                        <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50/60 dark:bg-gray-700/20 space-y-3">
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

                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <div>
                        <span class="text-xs uppercase font-bold text-gray-400">Total Belanja Nota</span>
                        <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400" x-text="formatCurrency(getTotal())"></div>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('procurements.index') }}" class="px-4 py-2.5 border border-slate-300 dark:border-slate-700 rounded-xl text-xs font-semibold uppercase text-slate-700 dark:text-slate-300">Batal</a>
                        <button type="submit" :disabled="submitting" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 disabled:opacity-60 text-white rounded-xl text-xs font-semibold uppercase shadow-md transition">
                            <span x-text="submitting ? 'Menyimpan & Generate Unit...' : 'Simpan Pengadaan & Generate Kode Unit'">Simpan Pengadaan &amp; Generate Kode Unit</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>
