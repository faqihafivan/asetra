<x-app-layout>
    @section('page_title', 'Mutasi Ruangan & BAST Aset')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Mutasi Ruangan</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Riwayat Mutasi Antar-Ruangan (BAST)</h1>
            </div>
            <a href="{{ route('asset_mutations.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                + Catat Mutasi Baru
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                <form action="{{ route('asset_mutations.index') }}" method="GET" class="flex gap-2 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. BAST, kode unit, penerima..." class="flex-1 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3 text-left">No. BAST &amp; Tanggal</th>
                            <th class="px-4 py-3 text-left">Unit Aset</th>
                            <th class="px-4 py-3 text-left">Perpindahan Ruangan</th>
                            <th class="px-4 py-3 text-left">PIC Penerima</th>
                            <th class="px-4 py-3 text-left">Petugas</th>
                            <th class="px-4 py-3 text-right">Cetak</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($mutations as $mut)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-mono text-xs font-bold text-indigo-600">{{ $mut->bast_number }}</div>
                                    <div class="text-xs text-gray-400">{{ $mut->mutation_date?->format('d M Y') }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $mut->assetUnit?->item?->name }}</div>
                                    <div class="text-xs font-mono text-blue-600">{{ $mut->assetUnit?->asset_code }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="text-gray-500">{{ $mut->fromLocation?->name }}</span>
                                    <span class="mx-1 font-bold text-blue-600">&rarr;</span>
                                    <span class="font-bold text-gray-900 dark:text-white">{{ $mut->toLocation?->name }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs">{{ $mut->pic_name }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $mut->creator?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('asset_mutations.bast', $mut) }}" target="_blank" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg text-xs font-semibold">
                                        Cetak BAST PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada riwayat mutasi aset.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($mutations->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $mutations->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
