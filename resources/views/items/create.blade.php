<x-app-layout>
    @section('page_title', 'Tambah Katalog Barang')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Gudang / Barang / Tambah</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Tambah Katalog Barang Baru</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700"
             x-data="{ itemType: '{{ old('item_type', 'aset') }}' }">
            <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Barang / Aset <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Komputer PC, Meja Siswa, Spidol Whiteboard" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tipe Barang <span class="text-red-500">*</span></label>
                        <select name="item_type" id="item_type" x-model="itemType" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                            @foreach(\App\Models\Item::ITEM_TYPES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('item_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div x-show="itemType === 'aset'">
                        <label for="kir_group" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pengelompokan KIR</label>
                        <select name="kir_group" id="kir_group" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            @foreach(\App\Models\Item::KIR_GROUPS as $key => $label)
                                <option value="{{ $key }}" @selected(old('kir_group', 'utama') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Lokasi Default Gudang</label>
                        <select name="location_id" id="location_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">-- Opsional / Gudang Utama --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Merk / Pabrikan</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand') }}" placeholder="Contoh: Lenovo, Makita, Snowman" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="model_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Model / Tipe (Kolom KIR)</label>
                        <input type="text" name="model_type" id="model_type" value="{{ old('model_type') }}" placeholder="Contoh: ThinkCentre M70t / HP1630" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="size" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Ukuran (Kolom KIR)</label>
                        <input type="text" name="size" id="size" value="{{ old('size') }}" placeholder="Contoh: 70 x 50 x 75 cm" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="material" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Bahan (Kolom KIR)</label>
                        <input type="text" name="material" id="material" value="{{ old('material') }}" placeholder="Contoh: Kayu / Besi / Plastik" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="unit" id="unit" value="{{ old('unit', 'Unit') }}" placeholder="Unit, Pcs, Rim, Roll, Set" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                    </div>

                    <div>
                        <label for="min_stock" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Minimal Stok (Alert) <span class="text-red-500">*</span></label>
                        <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', 1) }}" min="0" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="specification" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Spesifikasi Teknis</label>
                        <textarea name="specification" id="specification" rows="2" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('specification') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan Tambahan</label>
                        <textarea name="description" id="description" rows="2" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description') }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Foto Barang (Kamera / Galeri)</label>
                        <x-camera-capture name="photo" watermarkLabel="KATALOG BARANG" />
                        @error('photo')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('items.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 uppercase">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-blue-700 shadow-sm">Simpan Barang</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
