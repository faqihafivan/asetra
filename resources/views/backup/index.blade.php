<x-app-layout>
    @section('page_title', 'Full Backup Sistem (DB + Galeri)')

    <div class="max-w-xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Administrasi / Utilitas Backup Proxmox</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Backup Lengkap Sistem ASETRA</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-6 text-center space-y-5">
                <div class="mx-auto h-16 w-16 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.58 4 8 4s8-1.79 8-4M4 7c0-2.21 3.58-4 8-4s8 1.79 8 4" />
                    </svg>
                </div>

                <div class="space-y-1">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Arsip Backup Lengkap (.ZIP)</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Mengemas salinan database beserta seluruh folder galeri foto dokumentasi, nota pengadaan, dan Kop Surat SMKN 3 Palu ke dalam satu file ZIP.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-left">
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl border border-gray-200 dark:border-gray-600">
                        <p class="text-xxs text-gray-400 uppercase font-bold">Total File Media</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $photoCount }} file</p>
                    </div>
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/40 rounded-xl border border-gray-200 dark:border-gray-600">
                        <p class="text-xxs text-gray-400 uppercase font-bold">Ukuran Storage</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $storageSizeMb }} MB</p>
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <a href="{{ route('backup.download') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                        <svg class="h-5 w-5 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Full Backup (Database + Galeri .ZIP)
                    </a>

                    <a href="{{ route('backup.download-db') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 text-gray-700 dark:text-gray-200 font-semibold text-xs rounded-xl transition">
                        Unduh Database Saja (.SQL)
                    </a>
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700/30 px-6 py-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xxs text-gray-400">
                <span>Koneksi: <strong>{{ config('database.default') }}</strong></span>
                <span>Server Lokal Proxmox VE</span>
            </div>
        </div>
    </div>
</x-app-layout>
