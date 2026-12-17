<x-app-layout>
    @section('page_title', 'Pengaturan Sekolah & Pejabat KIR')

    <div class="space-y-6"
         x-data="{
            schoolName: @js(old('school_name', $setting->school_name)),
            city: @js(old('city', $setting->city)),
            activeSemester: @js(old('active_semester', $setting->active_semester)),
            principalName: @js(old('principal_name', $setting->principal_name)),
            principalNip: @js(old('principal_nip', $setting->principal_nip)),
            assetOfficerName: @js(old('asset_officer_name', $setting->asset_officer_name)),
            assetOfficerNip: @js(old('asset_officer_nip', $setting->asset_officer_nip)),
            letterheadPreview: @js($setting->letterhead_path ? asset($setting->letterhead_path) : ''),
            onLetterheadChange(event) {
                const file = event.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (e) => { this.letterheadPreview = e.target.result; };
                reader.readAsDataURL(file);
            }
         }">

        <x-admin-header
            eyebrow="Manajemen Admin · Identitas & Kop Resmi"
            title="Pengaturan Sekolah, Kop Surat & Pejabat KIR"
            subtitle="Perubahan nama pejabat, NIP, semester aktif, dan gambar kop surat langsung diterapkan pada seluruh cetakan PDF KIR F4 dan BAST." />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Settings Form --}}
            <div class="lg:col-span-7 bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
                <form action="{{ route('settings.school.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Identitas Sekolah &amp; Semester Aktif</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 mb-4">Digunakan sebagai standar tajuk dokumen dan default pencatatan transaksi ATK.</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label for="school_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Nama Sekolah *</label>
                                <input id="school_name" type="text" name="school_name" x-model="schoolName" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                            <div>
                                <label for="city" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Kota Dokumen *</label>
                                <input id="city" type="text" name="city" x-model="city" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="active_semester" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Semester Aktif (Default Pencatatan ATK) *</label>
                            <input id="active_semester" type="text" name="active_semester" x-model="activeSemester" placeholder="Contoh: Ganjil 2026/2027" required
                                   class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        </div>
                    </div>

                    <div class="pt-5 border-t border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Pejabat Penanda Tangan KIR F4</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 mb-4">Nama dan NIP otomatis tercetak pada blok tanda tangan kiri dan tengah KIR F4.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="principal_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Nama Kepala Sekolah *</label>
                                <input id="principal_name" type="text" name="principal_name" x-model="principalName" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                            <div>
                                <label for="principal_nip" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">NIP Kepala Sekolah</label>
                                <input id="principal_nip" type="text" name="principal_nip" x-model="principalNip"
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white font-mono focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                            <div>
                                <label for="asset_officer_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Nama Pengurus Barang Pembantu *</label>
                                <input id="asset_officer_name" type="text" name="asset_officer_name" x-model="assetOfficerName" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                            <div>
                                <label for="asset_officer_nip" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">NIP Pengurus Barang Pembantu</label>
                                <input id="asset_officer_nip" type="text" name="asset_officer_nip" x-model="assetOfficerNip"
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white font-mono focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 border-t border-slate-100 dark:border-slate-800">
                        <label for="letterhead" class="block text-sm font-bold text-slate-900 dark:text-white mb-1">Gambar Kop Surat Resmi (PNG / JPG)</label>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Disarankan banner horizontal (mis. 1600×280 px) agar tajam pada cetakan F4.</p>

                        <label for="letterhead"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 px-4 py-5 cursor-pointer hover:border-sky-400 dark:hover:border-sky-500 transition">
                            <svg class="h-7 w-7 text-sky-600 dark:text-sky-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200">Klik untuk pilih atau ganti gambar kop surat</span>
                            <span class="text-[11px] text-slate-400 mt-0.5">Format PNG atau JPG, maksimal 4 MB</span>
                            <input id="letterhead" type="file" name="letterhead" accept="image/png,image/jpeg,image/jpg" @change="onLetterheadChange($event)" class="sr-only">
                        </label>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-200 dark:border-slate-800">
                        <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Right Live KIR F4 Header & Signature Preview --}}
            <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-sky-600 dark:text-sky-400">Pratinjau Langsung</span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Simulasi Header &amp; Tanda Tangan KIR F4</h3>
                        </div>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 font-mono text-[10px] font-semibold text-slate-600 dark:text-slate-300" x-text="activeSemester || 'Semester'"></span>
                    </div>

                    {{-- Simulated F4 White Paper Sheet --}}
                    <div class="rounded-xl border border-slate-300 bg-white text-slate-900 p-4 shadow-inner space-y-4">
                        <template x-if="letterheadPreview">
                            <div class="border-b-2 border-slate-900 pb-2">
                                <img :src="letterheadPreview" alt="Pratinjau Kop Surat" class="max-h-20 w-full object-contain">
                            </div>
                        </template>
                        <template x-if="!letterheadPreview">
                            <div class="border-b-2 border-slate-900 pb-2 text-center">
                                <p class="text-[11px] font-extrabold uppercase tracking-wide" x-text="schoolName || 'SMK Negeri 3 Palu'"></p>
                                <p class="text-[10px] text-slate-500">Belum ada gambar kop surat diunggah</p>
                            </div>
                        </template>

                        <div class="text-center space-y-0.5">
                            <p class="text-[11px] font-extrabold tracking-wide uppercase">KARTU INVENTARIS RUANG (KIR)</p>
                            <p class="text-[10px] font-bold uppercase text-slate-600">RUANG : BENGKEL TEI (CONTOH)</p>
                        </div>

                        {{-- Mini Table Wireframe --}}
                        <div class="border border-slate-300 rounded overflow-hidden">
                            <div class="grid grid-cols-6 bg-slate-100 border-b border-slate-300 text-[8px] font-bold text-center py-1">
                                <span>NO</span>
                                <span class="col-span-2">NAMA BARANG</span>
                                <span>THN</span>
                                <span>JML</span>
                                <span>KEADAAN</span>
                            </div>
                            <div class="grid grid-cols-6 text-[8px] text-slate-500 text-center py-1.5 border-b border-slate-200">
                                <span>1</span>
                                <span class="col-span-2 text-left px-1 truncate">Oscilloscope Digital</span>
                                <span>2026</span>
                                <span>10 Unit</span>
                                <span>B:10</span>
                            </div>
                            <div class="grid grid-cols-6 text-[8px] font-bold bg-slate-50 py-1 px-2">
                                <span class="col-span-4 text-right pr-2">TOTAL</span>
                                <span class="col-span-2 text-right">Rp ...</span>
                            </div>
                        </div>

                        {{-- Signature 3-Column Preview --}}
                        <div class="pt-1 text-[9px] leading-snug">
                            <p class="text-right font-semibold uppercase mb-2" x-text="(city || 'PALU').toUpperCase() + ', {{ strtoupper(\Carbon\Carbon::now()->translatedFormat('d F Y')) }}'"></p>
                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div>
                                    <p class="text-slate-600">Mengetahui,</p>
                                    <p class="font-bold">Kepala Sekolah</p>
                                    <div class="h-6"></div>
                                    <p class="font-bold underline truncate" x-text="principalName || '-'"></p>
                                    <p class="text-[8px] text-slate-500 truncate" x-text="principalNip ? 'NIP. ' + principalNip : ''"></p>
                                </div>
                                <div>
                                    <p class="text-slate-600">&nbsp;</p>
                                    <p class="font-bold">Pengurus Barang</p>
                                    <div class="h-6"></div>
                                    <p class="font-bold underline truncate" x-text="assetOfficerName || '-'"></p>
                                    <p class="text-[8px] text-slate-500 truncate" x-text="assetOfficerNip ? 'NIP. ' + assetOfficerNip : ''"></p>
                                </div>
                                <div>
                                    <p class="text-slate-600">&nbsp;</p>
                                    <p class="font-bold">Penanggung Jawab</p>
                                    <div class="h-6"></div>
                                    <p class="font-bold underline truncate">Ka. Bengkel</p>
                                    <p class="text-[8px] text-slate-500">Per Ruangan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
