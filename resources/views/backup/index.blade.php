<x-app-layout>
    @section('page_title', 'Full Backup Sistem (DB + Galeri)')

    <div class="space-y-6"
         x-data="{
            copied: '',
            copyCmd(key, text) {
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(text);
                }
                this.copied = key;
                setTimeout(() => { if (this.copied === key) this.copied = ''; }, 2000);
            }
         }">

        <x-admin-header
            eyebrow="Manajemen Admin · Utilitas Backup Proxmox VE"
            title="Backup Lengkap Sistem ASETRA"
            subtitle="Amankan salinan database serta seluruh folder galeri dokumentasi, nota pengadaan, dan kop surat ke arsip lokal atau Synology Drive." />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Main Backup Console --}}
            <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                <div class="p-6 space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="h-12 w-12 rounded-2xl bg-sky-50 dark:bg-sky-950/60 border border-sky-200/70 dark:border-sky-800 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.58 4 8 4s8-1.79 8-4M4 7c0-2.21 3.58-4 8-4s8 1.79 8 4"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Arsip Backup Lengkap (.ZIP)</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
                                Mengemas salinan database beserta seluruh folder galeri foto dokumentasi, nota pengadaan, dan Kop Surat SMKN 3 Palu ke dalam satu paket ZIP siap simpan.
                            </p>
                        </div>
                    </div>

                    {{-- Storage & DB Stats --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total File Media</p>
                            <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ number_format($photoCount, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">file</span></p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ukuran Storage</p>
                            <p class="text-xl font-extrabold text-slate-900 dark:text-white mt-1 tabular-nums">{{ $storageSizeMb }} <span class="text-xs font-medium text-slate-500">MB</span></p>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Driver Database</p>
                            <p class="text-xl font-extrabold font-mono text-sky-600 dark:text-sky-400 mt-1 uppercase">{{ config('database.default') }}</p>
                        </div>
                    </div>

                    {{-- Contents Checklist --}}
                    <div class="rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 p-4">
                        <p class="text-xs font-bold text-slate-700 dark:text-slate-200 mb-2.5">Isi Paket Full Backup:</p>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600 dark:text-slate-300">
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                Dump database lengkap (.sql / .sqlite)
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500 shrink-0"></span>
                                Galeri foto pengadaan &amp; kondisi aset
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                Kop surat resmi &amp; lampiran sistem
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400 shrink-0"></span>
                                Manifest waktu server lokal
                            </li>
                        </ul>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ route('backup.download') }}"
                           class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition active:scale-[0.99]">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Unduh Full Backup (Database + Galeri .ZIP)
                        </a>

                        <a href="{{ route('backup.download-db') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-semibold text-xs rounded-xl transition">
                            Unduh Database Saja (.SQL)
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right Proxmox VE CLI Automation Card --}}
            <div class="lg:col-span-5 bg-[#0B1120] text-white rounded-2xl border border-slate-800 p-6 shadow-sm space-y-5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-[#E5A93B]">Otomatisasi Server Proxmox VE</span>
                    <h3 class="text-base font-bold mt-1">Perintah CLI &amp; Jadwal Cron Harian</h3>
                    <p class="text-xs text-slate-300 mt-1 leading-relaxed">
                        Jalankan via terminal VM/LXC untuk backup otomatis ke folder sinkronisasi Synology Drive tanpa membuka browser.
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-semibold text-slate-300">Backup Lengkap CLI</span>
                            <button type="button"
                                    @click="copyCmd('backup', 'php artisan asetra:backup')"
                                    class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 transition">
                                <span x-text="copied === 'backup' ? 'Tersalin!' : 'Salin'">Salin</span>
                            </button>
                        </div>
                        <code class="block font-mono text-xs text-emerald-300 break-all">php artisan asetra:backup</code>
                    </div>

                    <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="text-[11px] font-semibold text-slate-300">Arsip Paket Semester (Synology ZIP)</span>
                            <button type="button"
                                    @click="copyCmd('archive', 'php artisan asetra:archive-semester &quot;Ganjil 2026/2027&quot;')"
                                    class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 transition">
                                <span x-text="copied === 'archive' ? 'Tersalin!' : 'Salin'">Salin</span>
                            </button>
                        </div>
                        <code class="block font-mono text-xs text-amber-300 break-all">php artisan asetra:archive-semester &quot;Ganjil 2026/2027&quot;</code>
                    </div>

                    <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                        <span class="block text-[11px] font-semibold text-slate-300 mb-1.5">Contoh Crontab Harian (Pukul 23:00)</span>
                        <code class="block font-mono text-[11px] text-slate-300 break-all">0 23 * * * cd /var/www/asetra &amp;&amp; php artisan asetra:backup</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
