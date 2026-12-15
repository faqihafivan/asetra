<x-app-layout>
    @section('page_title', 'Ubah Ruangan / Lokasi')

    <div class="max-w-xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Master Data / Lokasi / Ubah</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Ubah Ruangan / Lokasi</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">
            <form action="{{ route('locations.update', $location) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Ruangan / Kelas / Bengkel <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $location->name) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="room_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Tipe Ruangan <span class="text-red-500">*</span></label>
                    <select name="room_type" id="room_type" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white" required>
                        @foreach(\App\Models\Location::ROOM_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('room_type', $location->room_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pic_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Penanggung Jawab (KIR)</label>
                        <input type="text" name="pic_name" id="pic_name" value="{{ old('pic_name', $location->pic_name) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label for="pic_nip" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">NIP Penanggung Jawab</label>
                        <input type="text" name="pic_nip" id="pic_nip" value="{{ old('pic_nip', $location->pic_nip) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('description', $location->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('locations.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold text-gray-700 uppercase">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-blue-700">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
