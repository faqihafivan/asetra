@props([
    'name' => 'asset_unit_ids[]',
    'locations' => collect(),
    'initialUnits' => collect(),
])

<div x-data="{
        q: '',
        locationId: '',
        results: [],
        selected: @js($initialUnits->values()),
        loading: false,
        timer: null,
        endpoint: '{{ route('api.asset_units.search') }}',
        init() {
            this.fetchUnits();
        },
        debouncedSearch() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.fetchUnits(), 220);
        },
        async fetchUnits() {
            this.loading = true;
            try {
                const params = new URLSearchParams();
                if (this.q.trim()) params.set('q', this.q.trim());
                if (this.locationId) params.set('location_id', this.locationId);
                const res = await fetch(`${this.endpoint}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const json = await res.json();
                    this.results = json.data || [];
                }
            } finally {
                this.loading = false;
            }
        },
        isSelected(id) {
            return this.selected.some(u => Number(u.id) === Number(id));
        },
        toggleUnit(unit) {
            if (this.isSelected(unit.id)) {
                this.removeUnit(unit.id);
            } else {
                this.selected.push(unit);
            }
        },
        removeUnit(id) {
            this.selected = this.selected.filter(u => Number(u.id) !== Number(id));
        }
    }"
    class="space-y-3">

    <!-- Hidden inputs submitted with form -->
    <template x-for="u in selected" :key="'hidden-' + u.id">
        <input type="hidden" name="{{ $name }}" :value="u.id">
    </template>

    <!-- Selected Chips -->
    <div x-show="selected.length > 0" x-cloak class="p-3 bg-sky-50/70 dark:bg-sky-950/30 border border-sky-200 dark:border-sky-800 rounded-xl space-y-2">
        <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-sky-800 dark:text-sky-300">
                Unit Terpilih (<span x-text="selected.length"></span>)
            </span>
            <button type="button" @click="selected = []" class="text-rose-600 hover:underline font-medium">Bersihkan</button>
        </div>
        <div class="flex flex-wrap gap-1.5">
            <template x-for="u in selected" :key="'chip-' + u.id">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white dark:bg-slate-800 border border-sky-200 dark:border-sky-700 text-xs text-slate-800 dark:text-slate-200 shadow-sm">
                    <span class="font-mono font-bold text-sky-600 dark:text-sky-400" x-text="u.asset_code"></span>
                    <span class="truncate max-w-[160px]" x-text="u.item_name"></span>
                    <button type="button" @click="removeUnit(u.id)" aria-label="Hapus unit terpilih" class="ml-0.5 text-slate-400 hover:text-rose-600 font-bold">&times;</button>
                </span>
            </template>
        </div>
    </div>

    <!-- Search Controls -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
        <div class="sm:col-span-2 relative">
            <input type="text" x-model="q" @input="debouncedSearch()"
                   placeholder="Cari kode register, nama barang, merek, seri..."
                   class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
        </div>
        @if($locations->isNotEmpty())
            <select x-model="locationId" @change="fetchUnits()"
                    class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                <option value="">Semua Ruangan</option>
                @foreach($locations as $loc)
                    <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                @endforeach
            </select>
        @endif
    </div>

    <!-- Results List -->
    <div class="max-h-64 overflow-y-auto border border-slate-200 dark:border-slate-800 rounded-xl divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
        <div x-show="loading" class="p-4 text-center text-xs text-slate-400">Mencari unit aset tersedia...</div>

        <template x-if="!loading && results.length === 0">
            <div class="p-5 text-center text-xs text-slate-400">Tidak ada unit aset tersedia yang cocok dengan pencarian.</div>
        </template>

        <template x-for="unit in results" :key="'res-' + unit.id">
            <label class="flex flex-wrap sm:flex-nowrap items-center gap-2 sm:gap-3 p-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 cursor-pointer text-xs transition"
                   :class="isSelected(unit.id) ? 'bg-sky-50/50 dark:bg-sky-950/20' : ''">
                <input type="checkbox" :checked="isSelected(unit.id)" @change="toggleUnit(unit)"
                       class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                <span class="font-mono font-bold text-sky-600 dark:text-sky-400 whitespace-nowrap" x-text="unit.asset_code"></span>
                <span class="font-semibold text-slate-900 dark:text-white flex-1 min-w-[140px]" x-text="unit.item_name + (unit.brand_model ? ' — ' + unit.brand_model : '')"></span>
                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300" x-text="unit.location_name"></span>
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold" x-text="unit.condition"></span>
            </label>
        </template>
    </div>
</div>
