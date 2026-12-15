<x-app-layout>
    @section('page_title', 'Usulan Penghapusan Aset (Rusak Berat)')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Penghapusan</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Daftar Usulan Penghapusan Aset (Rusak Berat &amp; Hilang)</h1>
            </div>
            <a href="{{ route('reports.export.pdf', ['type' => 'disposals']) }}" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                Unduh Rekap Usulan Penghapusan (PDF)
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode Unit</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Barang</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ruangan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Sumber Dana / Thn</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Nilai Perolehan</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Kondisi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Catatan Kerusakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($units as $unit)
                            @php $latestLog = $unit->conditionLogs->first(); @endphp
                            <tr>
                                <td class="px-4 py-3 text-xs font-mono font-bold text-blue-600">
                                    <a href="{{ route('asset_units.show', $unit) }}" class="hover:underline">{{ $unit->asset_code }}</a>
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white">{{ $unit->item?->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-300">{{ $unit->location?->name }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $unit->fundingSource?->name ?? '-' }} ({{ $unit->purchase_year }})</td>
                                <td class="px-4 py-3 text-sm text-right font-semibold">Rp {{ number_format($unit->unit_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">{{ $unit->condition }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400">
                                    {{ $latestLog?->notes ?: '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">Tidak ada aset berkondisi Rusak Berat atau Hilang.</td>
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
