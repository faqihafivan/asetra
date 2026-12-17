<x-app-layout>
    @section('page_title', 'Kartu Inventaris Ruang (KIR F4)')

    <div class="space-y-6" x-data="{ search: '', roomType: '' }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Dokumen Resmi / KIR SMKN 3 Palu</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Generator Kartu Inventaris Ruang (KIR F4)</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('asset_units.labels-f4') }}" target="_blank" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl text-xs font-semibold shadow-sm transition">
                    Stiker QR Massal (Opsional)
                </a>
                <a href="{{ route('kir.print-all') }}" target="_blank" class="px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                    Cetak Massal KIR Semua Ruangan (F4 PDF)
                </a>
            </div>
        </div>

        <!-- Instant Search & Room Type Filter Pills -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-md">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" x-model="search" placeholder="Cari nama ruangan atau penanggung jawab..."
                       class="block w-full pl-9 pr-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="roomType = ''"
                        :class="roomType === '' ? 'bg-slate-900 dark:bg-sky-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/70'"
                        class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                    Semua
                </button>
                @foreach(\App\Models\Location::ROOM_TYPES as $rtKey => $rtLabel)
                    <button type="button" @click="roomType = '{{ $rtKey }}'"
                            :class="roomType === '{{ $rtKey }}' ? 'bg-slate-900 dark:bg-sky-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/70'"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold transition">
                        {{ $rtLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($locations as $loc)
                @php
                    $searchHaystack = strtolower($loc->name . ' ' . ($loc->pic_name ?? ''));
                    $total = max(1, (int) $loc->total_units);
                    $pctB = $loc->total_units > 0 ? round(($loc->count_b / $total) * 100) : 0;
                    $pctKB = $loc->total_units > 0 ? round(($loc->count_kb / $total) * 100) : 0;
                    $pctRB = $loc->total_units > 0 ? max(0, 100 - $pctB - $pctKB) : 0;
                @endphp
                <div x-show="(roomType === '' || roomType === @js($loc->room_type)) && (@js($searchHaystack)).includes(search.toLowerCase())"
                     class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-5 flex flex-col justify-between space-y-4 hover:border-slate-300 dark:hover:border-slate-700 transition">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-sky-50 dark:bg-sky-950/40 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-800 uppercase">
                                    {{ \App\Models\Location::ROOM_TYPES[$loc->room_type] ?? $loc->room_type }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white mt-1.5">{{ $loc->name }}</h3>
                            </div>
                            <span class="text-lg font-extrabold text-sky-600 dark:text-sky-400 tabular-nums shrink-0">{{ $loc->total_units }} <span class="text-xs font-normal text-slate-400">unit</span></span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">PJ Ruangan: <strong class="text-slate-700 dark:text-slate-200">{{ $loc->pic_name ?: '-' }}</strong></p>

                        <!-- Mini condition progress bar -->
                        <div class="mt-3 h-1.5 w-full rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden flex">
                            @if($loc->total_units > 0)
                                <div class="bg-emerald-500 h-full" style="width: {{ $pctB }}%"></div>
                                <div class="bg-amber-400 h-full" style="width: {{ $pctKB }}%"></div>
                                <div class="bg-rose-500 h-full" style="width: {{ $pctRB }}%"></div>
                            @endif
                        </div>

                        <div class="grid grid-cols-3 gap-2 mt-3 text-center text-xs">
                            <div class="p-2 rounded-xl bg-emerald-50/70 dark:bg-emerald-950/30 border border-emerald-200/60 dark:border-emerald-900 text-emerald-800 dark:text-emerald-300">
                                <span class="block text-[10px]">Baik (B)</span>
                                <strong class="tabular-nums">{{ $loc->count_b }}</strong>
                            </div>
                            <div class="p-2 rounded-xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900 text-amber-800 dark:text-amber-300">
                                <span class="block text-[10px]">Kurang Baik</span>
                                <strong class="tabular-nums">{{ $loc->count_kb }}</strong>
                            </div>
                            <div class="p-2 rounded-xl bg-rose-50/70 dark:bg-rose-950/30 border border-rose-200/60 dark:border-rose-900 text-rose-800 dark:text-rose-300">
                                <span class="block text-[10px]">Rusak Berat</span>
                                <strong class="tabular-nums">{{ $loc->count_rb }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                        <span class="font-semibold text-slate-700 dark:text-slate-300 tabular-nums">Rp {{ number_format($loc->total_value, 0, ',', '.') }}</span>
                        <div class="flex gap-2">
                            <a href="{{ route('asset_units.labels-f4', ['location_id' => $loc->id]) }}" target="_blank" class="px-2.5 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 font-medium text-slate-600 dark:text-slate-300 transition">
                                Stiker QR (Opsional)
                            </a>
                            <a href="{{ route('kir.print-room', $loc) }}" target="_blank" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl font-semibold shadow-sm transition">
                                Cetak KIR F4
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
