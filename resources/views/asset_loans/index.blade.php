<x-app-layout>
    @section('page_title', 'Peminjaman & Pengembalian Alat')

    <div class="space-y-6" x-data="{ returnModal: null }">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Peminjaman</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Peminjaman &amp; Pengembalian Alat Praktik</h1>
            </div>
            <a href="{{ route('asset_loans.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                + Catat Peminjaman
            </a>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('asset_loans.index') }}" method="GET" class="flex flex-wrap gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no pinjam, peminjam, kode..." class="w-full max-w-xs px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <select name="status" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang Dipinjam</option>
                        <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Sudah Dikembalikan</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Filter</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No. Pinjam</th>
                            <th class="px-4 py-3 text-left">Unit Alat</th>
                            <th class="px-4 py-3 text-left">Peminjam &amp; Unit/Kelas</th>
                            <th class="px-4 py-3 text-left">Tgl Pinjam / Batas</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($loans as $loan)
                            @php $overdue = $loan->isOverdue(); @endphp
                            <tr class="{{ $overdue ? 'bg-rose-50/60 dark:bg-rose-950/20' : '' }}">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-blue-600">{{ $loan->loan_number }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $loan->assetUnit?->item?->name }}</div>
                                    <div class="text-xs font-mono text-gray-500">{{ $loan->assetUnit?->asset_code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-bold text-gray-900 dark:text-white">{{ $loan->borrower_name }}</div>
                                    <div class="text-gray-500">{{ $loan->borrower_unit ?: '-' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div>Pinjam: {{ $loan->loan_date?->format('d M Y') }}</div>
                                    <div class="{{ $overdue ? 'text-rose-600 font-bold' : 'text-gray-500' }}">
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
                                    <a href="{{ route('asset_loans.receipt', $loan) }}" target="_blank" class="text-indigo-600 hover:underline font-semibold">Struk PDF</a>
                                    @if($loan->status === 'dipinjam')
                                        <button type="button"
                                                @click="returnModal = { id: {{ $loan->id }}, number: '{{ $loan->loan_number }}', item: '{{ addslashes($loan->assetUnit?->item?->name ?? '') }}', action: '{{ route('asset_loans.return', $loan) }}' }"
                                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-semibold">
                                            Kembalikan
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada data peminjaman alat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($loans->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $loans->links() }}</div>
            @endif
        </div>

        <!-- Return Modal -->
        <div x-show="returnModal" x-cloak @keydown.escape.window="returnModal = null" role="dialog" aria-modal="true" aria-label="Proses pengembalian alat" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm p-4" @click.self="returnModal = null">
            <div class="bg-white dark:bg-slate-900 rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 dark:border-slate-800" x-show="returnModal">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-1">Proses Pengembalian Alat</h3>
                <p class="text-xs text-gray-500 mb-4" x-text="(returnModal?.number || '') + ' — ' + (returnModal?.item || '')"></p>
                <form :action="returnModal?.action" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kondisi Alat Saat Dikembalikan *</label>
                        <select name="condition_after" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            @foreach(\App\Models\AssetUnit::CONDITIONS as $k => $lbl)
                                <option value="{{ $k }}">{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Catatan Pengembalian / Kerusakan</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Foto Bukti (Opsional, wajib jika Rusak Berat / RB)</label>
                        <x-camera-capture name="photo" watermarkLabel="PENGEMBALIAN ALAT" />
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="returnModal = null" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold hover:bg-emerald-700">Konfirmasi Pengembalian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
