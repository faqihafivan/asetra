<x-app-layout>
    @section('page_title', 'Pengaturan Sekolah & Pejabat KIR')

    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Administrasi / Pengaturan Sekolah</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Identitas Sekolah, Kop Surat &amp; Pejabat Penanda Tangan KIR</h1>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
            <form action="{{ route('settings.school.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Sekolah *</label>
                        <input type="text" name="school_name" value="{{ old('school_name', $setting->school_name) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Kota Dokumen *</label>
                        <input type="text" name="city" value="{{ old('city', $setting->city) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Semester Aktif (Default Pencatatan ATK) *</label>
                    <input type="text" name="active_semester" value="{{ old('active_semester', $setting->active_semester) }}" placeholder="Contoh: Ganjil 2026/2027" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-gray-100 dark:border-gray-700">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Kepala Sekolah *</label>
                        <input type="text" name="principal_name" value="{{ old('principal_name', $setting->principal_name) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">NIP Kepala Sekolah</label>
                        <input type="text" name="principal_nip" value="{{ old('principal_nip', $setting->principal_nip) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Pengurus Barang Pembantu *</label>
                        <input type="text" name="asset_officer_name" value="{{ old('asset_officer_name', $setting->asset_officer_name) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">NIP Pengurus Barang Pembantu</label>
                        <input type="text" name="asset_officer_nip" value="{{ old('asset_officer_nip', $setting->asset_officer_nip) }}" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">Gambar Kop Surat Resmi SMKN 3 Palu (PNG / JPG)</label>
                    @if($setting->letterhead_path)
                        <div class="mb-3 p-3 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700">
                            <p class="text-xs text-gray-500 mb-2">Kop Surat Saat Ini:</p>
                            <img src="{{ asset($setting->letterhead_path) }}" alt="Kop Surat" class="max-h-28 w-auto object-contain">
                        </div>
                    @endif
                    <input type="file" name="letterhead" accept="image/png,image/jpeg,image/jpg" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Disarankan gambar banner horizontal (mis. 1600×280 px) agar tajam pada cetakan KIR F4.</p>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-200 dark:border-slate-800">
                    <button type="submit" class="px-5 py-2.5 bg-slate-900 dark:bg-sky-600 hover:bg-slate-800 dark:hover:bg-sky-500 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
