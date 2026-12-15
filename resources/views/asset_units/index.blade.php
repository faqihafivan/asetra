<x-app-layout>
    @section('page_title', 'Daftar Unit Aset Ber-KIR')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Unit Individual</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Daftar Unit Aset Ber-Kode Unik</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ request('location_id') ? route('kir.print-room', request('location_id')) : route('kir.index') }}" @if(request('location_id')) target="_blank" @endif class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                    Cetak KIR F4 (PDF)
                </a>
                <a href="{{ route('opening_balances.index') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                    + Saldo Awal Aset Lama
                </a>
                <a href="{{ route('asset_units.disposals') }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                    Usulan Penghapusan (RB)
                </a>
                <a href="{{ route('asset_units.labels-f4', request()->query()) }}" target="_blank" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg text-xs font-semibold uppercase shadow-sm">
                    Stiker QR (Opsional)
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('asset_units.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode unit, seri, nama..." class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <select name="location_id" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Ruangan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                    <select name="funding_source_id" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Sumber Dana</option>
                        @foreach($fundingSources as $fs)
                            <option value="{{ $fs->id }}" @selected(request('funding_source_id') == $fs->id)>{{ $fs->name }}</option>
                        @endforeach
                    </select>
                    <select name="condition" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Kondisi</option>
                        @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                            <option value="{{ $k }}" @selected(request('condition') === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    <select name="availability_status" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected(request('availability_status') === 'tersedia')>Tersedia</option>
                        <option value="dipinjam" @selected(request('availability_status') === 'dipinjam')>Dipinjam</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
                        @if(request()->anyFilled(['search', 'location_id', 'funding_source_id', 'condition', 'availability_status']))
                            <a href="{{ route('asset_units.index') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode Unit Aset</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Barang</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ruangan Aktif</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Sumber Dana / Thn</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Kondisi</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($units as $unit)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/20">
                                <td class="px-4 py-3.5 text-xs font-mono font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="hover:underline">{{ $unit->asset_code }}</a>
                                    @if($unit->is_initial_balance)
                                        <span class="ml-1 px-1.5 py-0.5 text-xxs rounded bg-amber-100 text-amber-800 font-sans">Saldo Awal</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-sm">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $unit->item?->name }}</div>
                                    <div class="text-xs text-gray-400">{{ $unit->item?->brand }} {{ $unit->item?->model_type }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-gray-700 dark:text-gray-300">{{ $unit->location?->name }}</td>
                                <td class="px-4 py-3.5 text-xs text-gray-600 dark:text-gray-400 tabular-nums">
                                    <span class="font-semibold">{{ $unit->fundingSource?->name ?? '-' }}</span> ({{ $unit->purchase_year }})
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @php
                                        $condBadge = match($unit->condition) {
                                            'B' => 'bg-emerald-100 text-emerald-800',
                                            'KB' => 'bg-amber-100 text-amber-800',
                                            'RB' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-gray-200 text-gray-800',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $condBadge }}">{{ $unit->condition }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $unit->isBorrowed() ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($unit->availability_status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs space-x-2 whitespace-nowrap">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="text-blue-600 hover:underline font-semibold">Detail</a>
                                    <a href="{{ route('asset_units.label-thermal', $unit) }}" target="_blank" class="text-gray-600 hover:underline">QR 80×40</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada unit aset tercatat. Tambahkan melalui Pengadaan atau Saldo Awal Aset Lama.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($units->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $units->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
