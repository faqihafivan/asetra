<x-app-layout>
    @section('page_title', 'Stock Opname (Audit Fisik Aset)')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Audit Fisik Semester</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Stock Opname &amp; Berita Acara Pemeriksaan Fisik</h1>
            </div>
        </div>

        @if(Auth::user()->canOperate())
            <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 p-5">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">Mulai Sesi Stock Opname Ruangan Baru</h2>
                <form action="{{ route('stock_opnames.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 items-end" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Ruangan / Lab / Bengkel *</label>
                        <select name="location_id" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Audit *</label>
                        <input type="date" name="opname_date" value="{{ old('opname_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Semester *</label>
                        <input type="text" name="semester" value="{{ old('semester', $activeSemester) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Catatan Audit</label>
                        <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Opsional..." class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <button type="submit" :disabled="submitting" class="w-full px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                            <span x-text="submitting ? 'Membuat Daftar...' : 'Mulai Checklist Audit'">Mulai Checklist Audit</span>
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex flex-wrap gap-3 items-center justify-between">
                <form action="{{ route('stock_opnames.index') }}" method="GET" class="flex flex-wrap gap-2.5">
                    <select name="location_id" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        <option value="">Semua Ruangan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                        <option value="finalized" @selected(request('status') === 'finalized')>Selesai (Final)</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700">Filter</button>
                    @if(request()->anyFilled(['location_id', 'status']))
                        <a href="{{ route('stock_opnames.index') }}" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No. Opname</th>
                            <th class="px-4 py-3 text-left">Ruangan</th>
                            <th class="px-4 py-3 text-left">Tanggal &amp; Semester</th>
                            <th class="px-4 py-3 text-center">Unit Diaudit</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($opnames as $so)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-sky-600 dark:text-sky-400">
                                    <a href="{{ route('stock_opnames.show', $so) }}" class="hover:underline">{{ $so->opname_number }}</a>
                                </td>
                                <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $so->location?->name }}</td>
                                <td class="px-4 py-3 text-xs text-slate-600 dark:text-slate-400">
                                    <div>{{ $so->opname_date?->format('d M Y') }}</div>
                                    <div>{{ $so->semester }}</div>
                                </td>
                                <td class="px-4 py-3 text-center font-bold tabular-nums">{{ $so->items_count }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if($so->isFinalized())
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Final</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Draft</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap text-xs">
                                    <a href="{{ route('stock_opnames.berita-acara', $so) }}" target="_blank" class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50">Berita Acara PDF</a>
                                    <a href="{{ route('stock_opnames.show', $so) }}" class="px-3 py-1.5 bg-slate-900 dark:bg-sky-600 text-white rounded-xl font-semibold">
                                        {{ $so->isFinalized() || !Auth::user()->canOperate() ? 'Lihat Hasil' : 'Isi Checklist' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="Belum ada sesi Stock Opname" description="Mulai pemeriksaan fisik inventaris per ruangan di akhir semester untuk menyinkronkan kondisi barang." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($opnames->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">{{ $opnames->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
