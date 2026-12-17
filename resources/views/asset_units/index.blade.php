<x-app-layout>
    @section('page_title', 'Daftar Unit Aset Ber-KIR')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Unit Individual</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Daftar Unit Aset Ber-Kode Unik</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('opening_balances.index') }}" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl text-xs font-semibold shadow-sm transition">
                    + Saldo Awal Aset Lama
                </a>
                <a href="{{ route('asset_units.disposals') }}" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-rose-200 dark:border-rose-800/60 text-rose-700 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-xl text-xs font-semibold shadow-sm transition">
                    Usulan Penghapusan (RB)
                </a>
                <a href="{{ route('asset_units.labels-f4', request()->query()) }}" target="_blank" class="px-3.5 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl text-xs font-semibold shadow-sm transition">
                    Stiker QR (Opsional)
                </a>
                <a href="{{ request('location_id') ? route('kir.print-room', request('location_id')) : route('kir.index') }}" @if(request('location_id')) target="_blank" @endif class="px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                    Cetak KIR F4 (PDF)
                </a>
            </div>
        </div>

        <!-- Roomy 2-Row Filter Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
            <form action="{{ route('asset_units.index') }}" method="GET" class="space-y-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Cari Unit / Barang</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Kode register, no. seri, nama barang..."
                               class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Ruangan Aktif</label>
                        <select name="location_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Semua Ruangan</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Sumber Dana</label>
                        <select name="funding_source_id" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Semua Sumber Dana</option>
                            @foreach($fundingSources as $fs)
                                <option value="{{ $fs->id }}" @selected(request('funding_source_id') == $fs->id)>{{ $fs->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 items-end">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Kondisi Fisik</label>
                        <select name="condition" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Semua Kondisi</option>
                            @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                <option value="{{ $k }}" @selected(request('condition') === $k)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">Status Peminjaman</label>
                        <select name="availability_status" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">Semua Status</option>
                            <option value="tersedia" @selected(request('availability_status') === 'tersedia')>Tersedia</option>
                            <option value="dipinjam" @selected(request('availability_status') === 'dipinjam')>Dipinjam</option>
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        @if(request()->anyFilled(['search', 'location_id', 'funding_source_id', 'condition', 'availability_status']))
                            <a href="{{ route('asset_units.index') }}" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50">Reset</a>
                        @endif
                        <button type="submit" class="px-5 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">Terapkan Filter</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($units as $unit)
                    @php
                        $condBadge = match($unit->condition) {
                            'B' => 'bg-emerald-100 text-emerald-800',
                            'KB' => 'bg-amber-100 text-amber-800',
                            'RB' => 'bg-rose-100 text-rose-800',
                            default => 'bg-slate-200 text-slate-800',
                        };
                    @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <a href="{{ route('asset_units.show', $unit) }}" class="text-sm font-bold text-slate-900 dark:text-white hover:text-sky-600 block truncate">
                                    {{ $unit->item?->name }}
                                </a>
                                <p class="text-xs font-mono font-semibold text-sky-600 dark:text-sky-400 mt-0.5">{{ $unit->asset_code }}</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold shrink-0 {{ $condBadge }}">{{ $unit->condition }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                            <span class="font-medium text-slate-700 dark:text-slate-300">{{ $unit->location?->name }}</span>
                            <span>&bull;</span>
                            <span>{{ $unit->fundingSource?->name ?? '-' }} ({{ $unit->purchase_year }})</span>
                            <span>&bull;</span>
                            <span class="{{ $unit->isBorrowed() ? 'text-purple-700 font-semibold' : 'text-sky-700 font-semibold' }}">{{ ucfirst($unit->availability_status) }}</span>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('asset_units.label-thermal', $unit) }}" target="_blank" class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-600 dark:text-slate-300">QR 80×40</a>
                            <a href="{{ route('asset_units.show', $unit) }}" class="px-3 py-1.5 bg-slate-900 dark:bg-sky-600 text-white rounded-xl text-xs font-semibold">Detail Unit</a>
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada unit aset tercatat" description="Tambahkan unit aset melalui menu Pengadaan atau Saldo Awal Aset Lama." :actionUrl="route('opening_balances.index')" actionLabel="Input Saldo Awal" />
                @endforelse
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kode Unit Aset</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama Barang</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Ruangan Aktif</th>
                            <th class="px-4 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Sumber Dana / Thn</th>
                            <th class="px-4 py-3 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Kondisi</th>
                            <th class="px-4 py-3 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($units as $unit)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-3.5 text-xs font-mono font-bold text-sky-600 dark:text-sky-400 whitespace-nowrap">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="hover:underline">{{ $unit->asset_code }}</a>
                                    @if($unit->is_initial_balance)
                                        <span class="ml-1 px-1.5 py-0.5 text-xxs rounded bg-amber-100 text-amber-800 font-sans">Saldo Awal</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-sm">
                                    <div class="font-semibold text-slate-900 dark:text-white">{{ $unit->item?->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $unit->item?->brand }} {{ $unit->item?->model_type }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-sm text-slate-700 dark:text-slate-300">{{ $unit->location?->name }}</td>
                                <td class="px-4 py-3.5 text-xs text-slate-600 dark:text-slate-400 tabular-nums">
                                    <span class="font-semibold">{{ $unit->fundingSource?->name ?? '-' }}</span> ({{ $unit->purchase_year }})
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    @php
                                        $condBadge = match($unit->condition) {
                                            'B' => 'bg-emerald-100 text-emerald-800',
                                            'KB' => 'bg-amber-100 text-amber-800',
                                            'RB' => 'bg-rose-100 text-rose-800',
                                            default => 'bg-slate-200 text-slate-800',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $condBadge }}">{{ $unit->condition }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $unit->isBorrowed() ? 'bg-purple-100 text-purple-800' : 'bg-sky-100 text-sky-800' }}">
                                        {{ ucfirst($unit->availability_status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right text-xs space-x-2 whitespace-nowrap">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="text-sky-600 hover:underline font-semibold">Detail</a>
                                    <a href="{{ route('asset_units.label-thermal', $unit) }}" target="_blank" class="text-slate-500 hover:underline">QR 80×40</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <x-empty-state title="Belum ada unit aset tercatat" description="Tambahkan unit aset melalui menu Pengadaan atau Saldo Awal Aset Lama." :actionUrl="route('opening_balances.index')" actionLabel="Input Saldo Awal" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($units->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">{{ $units->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
