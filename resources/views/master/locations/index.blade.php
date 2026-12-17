<x-app-layout>
    @section('page_title', 'Master Lokasi / Ruangan')

    <div class="space-y-6">
        <x-admin-header
            eyebrow="Data Master · Lokasi & Ruangan SMKN 3 Palu"
            title="Daftar Ruangan, Lab, Bengkel & Kelas"
            subtitle="Atur penanggung jawab ruangan (PIC) untuk blok tanda tangan KIR F4 dan akses cepat pencetakan kartu inventaris per ruang.">
            <x-slot:actions>
                <a href="{{ route('locations.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-sky-500 hover:bg-sky-400 rounded-xl font-bold text-xs text-slate-950 transition shadow-sm active:scale-95">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Ruangan
                </a>
            </x-slot:actions>
        </x-admin-header>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl overflow-hidden border border-slate-200/80 dark:border-slate-800">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('locations.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative w-full max-w-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama ruangan atau PIC..."
                               class="block w-full pl-9 pr-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                    </div>

                    <select name="room_type" class="border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">Semua Tipe Ruangan</option>
                        @foreach(\App\Models\Location::ROOM_TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(request('room_type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">
                        Filter
                    </button>

                    @if(request()->anyFilled(['search', 'room_type']))
                        <a href="{{ route('locations.index') }}" class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-slate-50/90 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-14">No</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Ruangan</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tipe</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Penanggung Jawab (KIR)</th>
                            <th class="px-6 py-3.5 text-center text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Unit Aset</th>
                            <th class="px-6 py-3.5 text-right text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($locations as $index => $location)
                            @php
                                $typeBadge = match($location->room_type) {
                                    'gudang' => 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800',
                                    'bengkel' => 'bg-sky-50 text-sky-800 border-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-800',
                                    'lab' => 'bg-emerald-50 text-emerald-800 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400 tabular-nums">{{ $locations->firstItem() + $index }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-slate-900 dark:text-white">
                                    {{ $location->name }}
                                    @if($location->description)
                                        <p class="text-xs font-normal text-slate-400 mt-0.5">{{ $location->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg border text-xs font-semibold {{ $typeBadge }}">
                                        {{ \App\Models\Location::ROOM_TYPES[$location->room_type] ?? ucfirst($location->room_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700 dark:text-slate-300">
                                    <div class="font-medium">{{ $location->pic_name ?: '-' }}</div>
                                    @if($location->pic_nip && $location->pic_nip !== '-')
                                        <div class="text-xs font-mono text-slate-400 mt-0.5">NIP. {{ $location->pic_nip }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-center font-bold text-slate-800 dark:text-slate-200 tabular-nums">
                                    {{ $location->asset_units_count }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm whitespace-nowrap">
                                    <div class="inline-flex justify-end items-center gap-1.5">
                                        <a href="{{ route('kir.print-room', $location) }}"
                                           target="_blank"
                                           title="Cetak KIR F4 Ruangan Ini"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-xs font-semibold transition">
                                            <svg class="h-3.5 w-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                            KIR
                                        </a>
                                        <a href="{{ route('locations.edit', $location) }}"
                                           aria-label="Ubah {{ $location->name }}"
                                           title="Ubah Ruangan"
                                           class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-sky-200 dark:border-sky-800 text-sky-700 dark:text-sky-300 bg-sky-50/70 dark:bg-sky-950/40 hover:bg-sky-100 dark:hover:bg-sky-900/60 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    aria-label="Hapus {{ $location->name }}"
                                                    title="Hapus Ruangan"
                                                    class="inline-flex items-center justify-center h-8 w-8 rounded-lg border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 bg-rose-50/70 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-900/60 transition">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="Tidak ada data ruangan" description="Tambahkan ruangan, bengkel, lab, atau kelas tujuan penempatan aset." :actionUrl="route('locations.create')" actionLabel="Tambah Ruangan" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($locations->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
