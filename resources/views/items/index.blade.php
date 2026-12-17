<x-app-layout>
    @section('page_title', 'Katalog Barang & Inventaris')

    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Gudang / Katalog Barang</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Daftar Barang &amp; Inventaris</h1>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('asset_units.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl font-semibold text-xs text-slate-700 dark:text-slate-200 hover:bg-slate-50 transition shadow-sm">
                    Lihat Unit Ber-KIR
                </a>
                <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 text-white rounded-xl font-semibold text-xs tracking-wide transition shadow-sm">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Barang
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <form action="{{ route('items.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Cari Barang</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode, nama, merk..." class="block w-full pl-9 pr-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Tipe Barang</label>
                        <select name="item_type" class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Semua Tipe</option>
                            @foreach(\App\Models\Item::ITEM_TYPES as $key => $label)
                                <option value="{{ $key }}" @selected(request('item_type') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                        <select name="category_id" class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Lokasi Default</label>
                        <select name="location_id" class="block w-full py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            <option value="">Semua Lokasi</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Filter Stok</label>
                        <label class="flex items-center justify-between cursor-pointer py-2 px-3 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 select-none">
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Stok Menipis</span>
                            <input type="checkbox" name="low_stock" value="1" @checked(request('low_stock')) class="sr-only peer">
                            <div class="relative w-10 h-5 bg-slate-300 dark:bg-slate-600 rounded-full peer peer-checked:bg-rose-600 transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:shadow-sm after:transition-transform peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end items-center gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    @if(request()->anyFilled(['search', 'item_type', 'category_id', 'location_id', 'low_stock']))
                        <a href="{{ route('items.index') }}" class="px-3.5 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($items as $item)
                    @php
                        $isLowConsumable = $item->isConsumable() && $item->isStockLow();
                        $typeBadge = match($item->item_type) {
                            'atk' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'bahan_praktik' => 'bg-teal-50 text-teal-700 border-teal-200',
                            default => 'bg-sky-50 text-sky-700 border-sky-200',
                        };
                        $typeLabel = match($item->item_type) {
                            'atk' => 'ATK',
                            'bahan_praktik' => 'Bahan Praktik',
                            default => 'Aset Ber-KIR' . ($item->kir_group === 'mobiler' ? ' · Mobiler' : ''),
                        };
                    @endphp
                    <div class="p-4 space-y-3 {{ $isLowConsumable ? 'bg-rose-50/30 dark:bg-rose-950/10' : '' }}">
                        <div class="flex items-start gap-3">
                            @if($item->photo_path)
                                <img src="{{ asset($item->photo_path) }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="h-11 w-11 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                            @else
                                <div class="h-11 w-11 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700 flex items-center justify-center text-slate-400 shrink-0">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('items.show', $item) }}" class="text-sm font-bold text-slate-900 dark:text-white hover:text-sky-600 block truncate">{{ $item->name }}</a>
                                <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                    <span class="text-[11px] font-mono text-slate-500">{{ $item->code }}</span>
                                    <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-md border {{ $typeBadge }}">{{ $typeLabel }}</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0 tabular-nums">
                                <span class="text-sm font-extrabold {{ $isLowConsumable ? 'text-rose-600' : 'text-slate-900 dark:text-white' }}">
                                    {{ $item->isAsset() ? $item->asset_units_count : $item->stock }}
                                </span>
                                <span class="block text-[11px] text-slate-500">{{ $item->unit }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $item->category?->name ?? '-' }} &bull; {{ $item->location?->name ?? '-' }}</span>
                            @if($isLowConsumable)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-700">Stok Limit</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('items.show', $item) }}" class="min-h-[44px] px-3 inline-flex items-center rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-700 dark:text-slate-200">Detail</a>
                            <a href="{{ route('items.edit', $item) }}" class="min-h-[44px] px-3 inline-flex items-center rounded-xl border border-sky-200 text-xs font-semibold text-sky-700 bg-sky-50/70">Ubah</a>
                            <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Hapus {{ $item->name }}" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-rose-200 text-rose-600 bg-rose-50/70">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Tidak Ada Barang Ditemukan" description="Ubah filter pencarian atau tambahkan katalog barang baru." :actionUrl="route('items.create')" actionLabel="Tambah Barang Baru" />
                @endforelse
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Barang &amp; Kode</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kategori</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Merk / Model</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Stok / Unit</th>
                            <th scope="col" class="px-4 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Lokasi Default</th>
                            <th scope="col" class="px-4 py-3.5 text-right text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($items as $item)
                            @php
                                $isLowConsumable = $item->isConsumable() && $item->isStockLow();
                                $typeBadge = match($item->item_type) {
                                    'atk' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'bahan_praktik' => 'bg-teal-50 text-teal-700 border-teal-200',
                                    default => 'bg-sky-50 text-sky-700 border-sky-200',
                                };
                                $typeLabel = match($item->item_type) {
                                    'atk' => 'ATK',
                                    'bahan_praktik' => 'Bahan Praktik',
                                    default => 'Aset Ber-KIR' . ($item->kir_group === 'mobiler' ? ' · Mobiler' : ''),
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors {{ $isLowConsumable ? 'bg-rose-50/30 dark:bg-rose-950/10' : '' }}">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3 min-w-[220px]">
                                        @if($item->photo_path)
                                            <img src="{{ asset($item->photo_path) }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="h-10 w-10 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                                        @else
                                            <div class="h-10 w-10 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700 flex items-center justify-center text-slate-400 shrink-0">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('items.show', $item) }}" class="text-sm font-semibold text-slate-900 dark:text-white hover:text-sky-600 transition-colors block truncate">
                                                {{ $item->name }}
                                            </a>
                                            <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                                                <span class="text-[11px] font-mono text-slate-500 dark:text-slate-400 tabular-nums">{{ $item->code }}</span>
                                                <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-md border {{ $typeBadge }}">{{ $typeLabel }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 text-sm text-slate-700 dark:text-slate-300">
                                    {{ $item->category?->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3.5 text-sm text-slate-700 dark:text-slate-300">
                                    <div>{{ $item->brand ?: '-' }}</div>
                                    @if($item->model_type)
                                        <div class="text-xs text-slate-400">{{ $item->model_type }}</div>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 text-sm">
                                    <div class="flex items-center gap-1.5 tabular-nums">
                                        <span class="font-bold {{ $isLowConsumable ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-white' }}">
                                            {{ $item->isAsset() ? $item->asset_units_count : $item->stock }}
                                        </span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $item->unit }}
                                        </span>
                                        @if($isLowConsumable)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-400" title="Minimal stok: {{ $item->min_stock }}">
                                                Stok Limit
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 text-sm text-slate-600 dark:text-slate-400">
                                    {{ $item->location?->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('items.show', $item) }}" aria-label="Detail {{ $item->name }}" title="Lihat Detail"
                                           class="inline-flex items-center justify-center h-11 w-11 sm:h-9 sm:w-9 rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('items.print-label', $item) }}" target="_blank" aria-label="Cetak Stiker QR {{ $item->name }}" title="Cetak Stiker QR"
                                           class="inline-flex items-center justify-center h-11 w-11 sm:h-9 sm:w-9 rounded-lg border border-emerald-200 dark:border-emerald-800/60 text-emerald-700 dark:text-emerald-400 bg-emerald-50/60 dark:bg-emerald-950/20 hover:bg-emerald-100 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('items.edit', $item) }}" aria-label="Ubah {{ $item->name }}" title="Ubah Barang"
                                           class="inline-flex items-center justify-center h-11 w-11 sm:h-9 sm:w-9 rounded-lg border border-sky-200 dark:border-sky-800/60 text-sky-700 dark:text-sky-400 bg-sky-50/60 dark:bg-sky-950/20 hover:bg-sky-100 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('items.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus {{ $item->name }}" title="Hapus Barang"
                                                    class="inline-flex items-center justify-center h-11 w-11 sm:h-9 sm:w-9 rounded-lg border border-rose-200 dark:border-rose-800/60 text-rose-600 dark:text-rose-400 bg-rose-50/60 dark:bg-rose-950/20 hover:bg-rose-100 transition">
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
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-4">
                                        <svg viewBox="0 0 200 160" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-36 h-auto opacity-80">
                                            <rect x="40" y="55" width="120" height="85" rx="8" fill="#f1f5f9"/>
                                            <rect x="40" y="55" width="120" height="85" rx="8" stroke="#cbd5e1" stroke-width="1.5"/>
                                            <rect x="55" y="75" width="40" height="30" rx="4" fill="#e2e8f0"/>
                                            <rect x="105" y="75" width="40" height="30" rx="4" fill="#e2e8f0"/>
                                            <rect x="55" y="115" width="90" height="10" rx="3" fill="#cbd5e1"/>
                                            <circle cx="100" cy="35" r="20" fill="#e0f2fe"/>
                                            <path d="M92 35 l5 6 l12 -12" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <div>
                                            <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Tidak Ada Barang Ditemukan</p>
                                            <p class="text-xs text-slate-400 mt-1">Ubah filter pencarian atau tambahkan katalog barang baru.</p>
                                        </div>
                                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-xl hover:bg-slate-800 transition">
                                            Tambah Barang Baru
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
