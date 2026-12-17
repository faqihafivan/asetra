<x-app-layout>
    @section('page_title', 'Master Lokasi / Ruangan')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Master Data / Lokasi &amp; Ruangan SMKN 3 Palu</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Daftar Ruangan, Lab, Bengkel &amp; Kelas</h1>
            </div>
            <div>
                <a href="{{ route('locations.create') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 dark:bg-sky-600 rounded-xl font-semibold text-xs text-white hover:bg-slate-800 dark:hover:bg-sky-500 transition shadow-sm">
                    <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Ruangan
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl overflow-hidden border border-slate-200/80 dark:border-slate-800">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('locations.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative w-full max-w-xs">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama ruangan atau PIC..." class="block w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <select name="room_type" class="border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 focus:ring-2 focus:ring-sky-500">
                        <option value="">Semua Tipe Ruangan</option>
                        @foreach(\App\Models\Location::ROOM_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(request('room_type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">Filter</button>
                    @if(request()->anyFilled(['search', 'room_type']))
                        <a href="{{ route('locations.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Nama Ruangan</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase">Penanggung Jawab (KIR)</th>
                            <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase">Unit Aset</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($locations as $index => $location)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20">
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $locations->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $location->name }}
                                    @if($location->description)
                                        <p class="text-xs font-normal text-gray-400 mt-0.5">{{ $location->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                        {{ \App\Models\Location::ROOM_TYPES[$location->room_type] ?? ucfirst($location->room_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                                    <div>{{ $location->pic_name ?: '-' }}</div>
                                    @if($location->pic_nip && $location->pic_nip !== '-')
                                        <div class="text-xs text-gray-400">NIP. {{ $location->pic_nip }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-center font-bold text-gray-800 dark:text-gray-200">
                                    {{ $location->asset_units_count }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm">
                                    <div class="flex justify-end items-center space-x-2">
                                        <a href="{{ route('locations.edit', $location) }}" class="text-blue-600 hover:text-blue-900 p-1.5 rounded-lg hover:bg-blue-50" title="Ubah">Ubah</a>
                                        <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 p-1.5 rounded-lg hover:bg-red-50" title="Hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"><x-empty-state title="Tidak ada data ruangan" description="Tambahkan ruangan, bengkel, lab, atau kelas tujuan penempatan aset." :actionUrl="route('locations.create')" actionLabel="Tambah Ruangan" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($locations->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
