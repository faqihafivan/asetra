<x-app-layout>
    @section('page_title', 'Peminjaman & Pengembalian Alat')

    <div class="space-y-6" x-data="{ returnModal: null }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Peminjaman</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Peminjaman &amp; Pengembalian Alat Praktik</h1>
            </div>
            <a href="{{ route('asset_loans.create') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                + Catat Peminjaman
            </a>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('asset_loans.index') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no pinjam, peminjam, kode..." class="w-full sm:max-w-xs px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    <select name="status" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang Dipinjam</option>
                        <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Sudah Dikembalikan</option>
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">Filter</button>
                        @if(request()->anyFilled(['search', 'status']))
                            <a href="{{ route('asset_loans.index') }}" class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Mobile Card List -->
            <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($loans as $loan)
                    @php $overdue = $loan->isOverdue(); @endphp
                    <div class="p-4 space-y-2.5 {{ $overdue ? 'bg-rose-50/40 dark:bg-rose-950/15' : '' }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $loan->assetUnit?->item?->name }}</p>
                                <p class="text-xs font-mono font-semibold text-sky-600 dark:text-sky-400">{{ $loan->loan_number }} &bull; {{ $loan->assetUnit?->asset_code }}</p>
                            </div>
                            @if($loan->status === 'dipinjam')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 {{ $overdue ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $overdue ? 'Terlambat' : 'Dipinjam' }}
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 bg-emerald-100 text-emerald-800">
                                    Kembali ({{ $loan->condition_after }})
                                </span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-600 dark:text-slate-400">
                            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $loan->borrower_name }}</span>
                            <span>({{ $loan->borrower_unit ?: '-' }})</span>
                            <span class="block mt-0.5 {{ $overdue ? 'text-rose-600 font-semibold' : '' }}">
                                {{ $loan->loan_date?->format('d M Y') }} s/d {{ $loan->due_date?->format('d M Y') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('asset_loans.receipt', $loan) }}" target="_blank" class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200">Struk PDF</a>
                            @if($loan->status === 'dipinjam')
                                <button type="button"
                                        @click="returnModal = { id: {{ $loan->id }}, number: '{{ $loan->loan_number }}', item: '{{ addslashes($loan->assetUnit?->item?->name ?? '') }}', action: '{{ route('asset_loans.return', $loan) }}' }"
                                        class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold">
                                    Kembalikan
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <x-empty-state title="Belum ada data peminjaman alat" description="Catat peminjaman unit alat praktik bengkel atau lab." :actionUrl="route('asset_loans.create')" actionLabel="Catat Peminjaman" />
                @endforelse
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800 text-sm">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60 text-[11px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No. Pinjam</th>
                            <th class="px-4 py-3 text-left">Unit Alat</th>
                            <th class="px-4 py-3 text-left">Peminjam &amp; Unit/Kelas</th>
                            <th class="px-4 py-3 text-left">Tgl Pinjam / Batas</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($loans as $loan)
                            @php $overdue = $loan->isOverdue(); @endphp
                            <tr class="{{ $overdue ? 'bg-rose-50/50 dark:bg-rose-950/20' : 'hover:bg-slate-50/60 dark:hover:bg-slate-800/40' }} transition-colors">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-sky-600">{{ $loan->loan_number }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900 dark:text-white">{{ $loan->assetUnit?->item?->name }}</div>
                                    <div class="text-xs font-mono text-slate-500">{{ $loan->assetUnit?->asset_code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $loan->borrower_name }}</div>
                                    <div class="text-slate-500">{{ $loan->borrower_unit ?: '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div>Pinjam: {{ $loan->loan_date?->format('d M Y') }}</div>
                                    <div class="{{ $overdue ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
                                        Batas: {{ $loan->due_date?->format('d M Y') }} {{ $overdue ? '(TERLAMBAT)' : '' }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($loan->status === 'dipinjam')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $overdue ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $overdue ? 'Terlambat' : 'Dipinjam' }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Kembali ({{ $loan->condition_after }})
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap text-xs">
                                    <a href="{{ route('asset_loans.receipt', $loan) }}" target="_blank" class="text-sky-600 hover:underline font-semibold">Struk PDF</a>
                                    @if($loan->status === 'dipinjam')
                                        <button type="button"
                                                @click="returnModal = { id: {{ $loan->id }}, number: '{{ $loan->loan_number }}', item: '{{ addslashes($loan->assetUnit?->item?->name ?? '') }}', action: '{{ route('asset_loans.return', $loan) }}' }"
                                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold shadow-sm transition">
                                            Kembalikan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <x-empty-state title="Belum ada data peminjaman alat" description="Catat peminjaman unit alat praktik bengkel atau lab." :actionUrl="route('asset_loans.create')" actionLabel="Catat Peminjaman" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($loans->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">{{ $loans->links() }}</div>
            @endif
        </div>

        <!-- Return Modal -->
        <div x-show="returnModal" x-cloak @keydown.escape.window="returnModal = null" role="dialog" aria-modal="true" aria-label="Proses pengembalian alat" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4" @click.self="returnModal = null">
            <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 dark:border-slate-800" x-show="returnModal">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1">Proses Pengembalian Alat</h3>
                <p class="text-xs text-slate-500 mb-4" x-text="(returnModal?.number || '') + ' — ' + (returnModal?.item || '')"></p>
                <form :action="returnModal?.action" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kondisi Alat Saat Dikembalikan *</label>
                        <select name="condition_after" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white">
                            @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Catatan Pengembalian / Kerusakan</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Foto Bukti (Opsional, wajib jika Rusak Berat / RB)</label>
                        <x-camera-capture name="photo" watermarkLabel="PENGEMBALIAN ALAT" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="returnModal = null" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-semibold hover:bg-emerald-700">Konfirmasi Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
