<x-app-layout>
    @section('page_title', 'Catat Peminjaman Alat')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Inventaris Aset / Peminjaman / Baru</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Catat Peminjaman Alat Praktik (Single / Multi-Alat)</h1>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('asset_loans.store') }}" method="POST" class="space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">Cari &amp; Pilih Unit Alat (Bisa Lebih dari 1 Alat dalam 1 Struk) *</label>
                    <x-unit-picker name="asset_unit_ids[]" :locations="$locations" :initialUnits="$initialSelectedUnits" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Peminjam *</label>
                        <input type="text" name="borrower_name" value="{{ old('borrower_name') }}" placeholder="Nama Guru / Siswa" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kelas / Jurusan / Unit</label>
                        <input type="text" name="borrower_unit" value="{{ old('borrower_unit') }}" placeholder="Contoh: XII TEI 1 / Guru TKR" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tanggal Pinjam *</label>
                        <input type="date" name="loan_date" value="{{ old('loan_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Batas Tanggal Kembali *</label>
                        <input type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+3 days'))) }}" required class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Keperluan Peminjaman</label>
                    <textarea name="purpose" rows="2" placeholder="Contoh: Praktik instalasi kelas XI" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">{{ old('purpose') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                    <a href="{{ route('asset_loans.index') }}" class="px-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 transition">Batal</a>
                    <button type="submit" :disabled="submitting" class="px-5 py-2 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 disabled:opacity-60 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan Peminjaman'">Simpan Peminjaman</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
