<x-app-layout>
    @section('page_title', 'Ubah Katalog Barang')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Gudang / Barang / Ubah</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Ubah Barang: {{ $item->code }}</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700"
             x-data="{ itemType: '{{ old('item_type', $item->item_type) }}' }">
            <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Barang / Aset <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tipe Barang <span class="text-red-500">*</span></label>
                        <select name="item_type" id="item_type" x-model="itemType" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                            @foreach(\App\Models\Item::ITEM_TYPES as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="itemType === 'aset'">
                        <label for="kir_group" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Pengelompokan KIR</label>
                        <select name="kir_group" id="kir_group" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            @foreach(\App\Models\Item::KIR_GROUPS as $key => $label)
                                <option value="{{ $key }}" @selected(old('kir_group', $item->kir_group) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" id="category_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="location_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Lokasi Default Gudang</label>
                        <select name="location_id" id="location_id" class="mt-1 block w-full py-2 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="">-- Opsional --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id', $item->location_id) == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="brand" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Merk / Pabrikan</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $item->brand) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="model_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Model / Tipe (Kolom KIR)</label>
                        <input type="text" name="model_type" id="model_type" value="{{ old('model_type', $item->model_type) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="size" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Ukuran (Kolom KIR)</label>
                        <input type="text" name="size" id="size" value="{{ old('size', $item->size) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="material" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Bahan (Kolom KIR)</label>
                        <input type="text" name="material" id="material" value="{{ old('material', $item->material) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>

                    <div>
                        <label for="unit" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Satuan Barang <span class="text-red-500">*</span></label>
                        <input type="text" name="unit" id="unit" value="{{ old('unit', $item->unit) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                    </div>

                    <div>
                        <label for="min_stock" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Minimal Stok (Alert) <span class="text-red-500">*</span></label>
                        <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                    </div>

                    <div class="md:col-span-2">
                        <label for="specification" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Spesifikasi Lengkap</label>
                        <textarea name="specification" id="specification" rows="2" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('specification', $item->specification) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Keterangan Tambahan</label>
                        <textarea name="description" id="description" rows="2" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-1">Foto Barang Baru (Opsional)</label>
                        @if($item->photo_path)
                            <img src="{{ asset($item->photo_path) }}" alt="{{ $item->name }}" class="h-20 w-24 object-cover rounded-lg mb-2 border">
                        @endif
                        <x-camera-capture name="photo" :watermarkLabel="$item->code" />
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('items.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 uppercase">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-blue-700 shadow-sm">Perbarui Barang</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
