<x-app-layout>
    @section('page_title', 'Kartu Inventaris Ruang (KIR F4)')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Dokumen Resmi / KIR SMKN 3 Palu</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Generator Kartu Inventaris Ruang (KIR F4)</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('kir.print-all') }}" target="_blank" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                    Cetak Massal KIR Semua Ruangan (F4 PDF)
                </a>
                <a href="{{ route('asset_units.labels-f4') }}" target="_blank" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg text-xs font-semibold uppercase shadow-sm">
                    Stiker QR Massal (Opsional)
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($locations as $loc)
                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-5 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="px-2 py-0.5 text-xxs font-bold rounded bg-blue-100 text-blue-800 uppercase">
                                    {{ \App\Models\Location::ROOM_TYPES[$loc->room_type] ?? $loc->room_type }}
                                </span>
                                <h3 class="text-base font-bold text-gray-900 dark:text-white mt-1.5">{{ $loc->name }}</h3>
                            </div>
                            <span class="text-lg font-extrabold text-blue-600 tabular-nums">{{ $loc->total_units }} <span class="text-xs font-normal text-gray-400">unit</span></span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">PJ Ruangan: <strong>{{ $loc->pic_name ?: '-' }}</strong></p>

                        <div class="grid grid-cols-3 gap-2 mt-3 text-center text-xs">
                            <div class="p-2 rounded-lg bg-emerald-50 text-emerald-800">
                                <span class="block text-xxs">Baik (B)</span>
                                <strong>{{ $loc->count_b }}</strong>
                            </div>
                            <div class="p-2 rounded-lg bg-amber-50 text-amber-800">
                                <span class="block text-xxs">Kurang Baik</span>
                                <strong>{{ $loc->count_kb }}</strong>
                            </div>
                            <div class="p-2 rounded-lg bg-rose-50 text-rose-800">
                                <span class="block text-xxs">Rusak Berat</span>
                                <strong>{{ $loc->count_rb }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-800 text-xs">
                        <span class="font-semibold text-gray-700 dark:text-gray-300 tabular-nums">Rp {{ number_format($loc->total_value, 0, ',', '.') }}</span>
                        <div class="flex gap-2">
                            <a href="{{ route('asset_units.labels-f4', ['location_id' => $loc->id]) }}" target="_blank" class="px-2.5 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 font-medium text-gray-600 dark:text-gray-300">
                                Stiker QR (Opsional)
                            </a>
                            <a href="{{ route('kir.print-room', $loc) }}" target="_blank" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-sm">
                                Cetak KIR F4
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
