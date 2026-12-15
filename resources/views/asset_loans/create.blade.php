<x-app-layout>
    @section('page_title', 'Catat Peminjaman Alat')

    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Inventaris Aset / Peminjaman / Baru</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Catat Peminjaman Alat Praktik</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">
            <form action="{{ route('asset_loans.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Pilih Unit Alat (Status Tersedia) *</label>
                    <select name="asset_unit_id" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">-- Pilih Unit Alat --</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" @selected(old('asset_unit_id', $selectedUnitId) == $u->id)>
                                [{{ $u->asset_code }}] {{ $u->item?->name }} — {{ $u->location?->name }} ({{ $u->condition }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Peminjam *</label>
                        <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" placeholder="Nama Guru / Siswa" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Kelas / Jurusan / Unit</label>
                        <input type="text" name="borrower_unit" value="{{ old('borrower_unit') }}" placeholder="Contoh: XII TEI 1 / Guru TKR" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Pinjam *</label>
                        <input type="date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Batas Tanggal Kembali *</label>
                        <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Keperluan Peminjaman</label>
                    <textarea name="purpose" rows="2" placeholder="Contoh: Praktik instalasi kelas XI" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('purpose') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('asset_loans.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold uppercase text-gray-700">Batal</a>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold uppercase shadow-sm">
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
