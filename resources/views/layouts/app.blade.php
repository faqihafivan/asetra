<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: $persist(false).as('asetra-dark-mode') }" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ASETRA') }} — SMKN 3 Palu</title>

        <script>
            try {
                if (localStorage.getItem('asetra-dark-mode') === 'true') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F6F7F9] text-slate-900 dark:bg-slate-950 dark:text-slate-100"
          x-data="{
              sidebarOpen: false,
              sidebarCollapsed: $persist(false).as('asetra-sidebar-collapsed'),
              mobileSidebarOpen: false
          }">

        @php
            $schoolSetting ??= null;
            $lowStockItemsCount ??= 0;
            $desktopLinkBase = 'flex items-center px-3 py-2 rounded-xl text-[13px] font-medium transition-all duration-150';
            $desktopActive = 'bg-sky-500/15 text-sky-400 border border-sky-400/25 font-semibold shadow-sm';
            $desktopIdle = 'text-slate-300/90 hover:bg-white/[0.06] hover:text-white border border-transparent';
        @endphp

        <div class="min-h-screen flex flex-col md:flex-row">

            <!-- SIDEBAR: DESKTOP (DEEP OBSIDIAN SLATE) -->
            <aside class="hidden md:flex flex-col flex-shrink-0 bg-[#0B1120] text-slate-300 border-r border-slate-800/80 transition-all duration-300 ease-in-out"
                   :class="sidebarCollapsed ? 'w-20' : 'w-64'">
                <!-- Sidebar Header -->
                <div class="flex items-center border-b border-white/[0.07] transition-all duration-300"
                     :class="sidebarCollapsed ? 'h-20 flex-col justify-center p-2 gap-1.5' : 'h-16 justify-between px-4'">
                    <a href="{{ route('dashboard') }}" class="flex items-center transition-all duration-300"
                       :class="sidebarCollapsed ? 'justify-center' : 'gap-3'">
                        <div class="p-1.5 bg-white/10 rounded-xl border border-white/10 shrink-0">
                            <img src="{{ asset('logo.png') }}" class="h-6 w-6 object-contain" width="24" height="24" alt="ASETRA">
                        </div>
                        <div :class="sidebarCollapsed ? 'hidden' : 'block'">
                            <span class="font-extrabold text-base tracking-wider text-white block leading-none">ASETRA</span>
                            <span class="text-[10px] font-semibold text-sky-400/90 tracking-widest uppercase block mt-1 leading-none">SMKN 3 PALU</span>
                        </div>
                    </a>

                    <button @click="sidebarCollapsed = !sidebarCollapsed" aria-label="Ciutkan atau lebarkan sidebar"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.08] focus:outline-none transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!sidebarCollapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                            <path x-show="sidebarCollapsed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Sidebar Navigation -->
                <div class="flex-1 flex flex-col justify-between overflow-y-auto px-3 py-4 space-y-5">
                    <nav class="space-y-1">
                        <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500" :class="sidebarCollapsed ? 'hidden' : 'block'">Utama</p>

                        <a href="{{ route('dashboard') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('dashboard') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Dashboard">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Dashboard</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500" :class="sidebarCollapsed ? 'hidden' : 'block'">Inventaris &amp; Aset</p>

                        <a href="{{ route('items.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('items.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Katalog Barang">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Katalog Barang</span>
                        </a>

                        <a href="{{ route('asset_units.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_units.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Unit Aset & QR">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Unit Aset &amp; QR</span>
                        </a>

                        @if(Auth::user()->canOperate())
                        <a href="{{ route('opening_balances.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('opening_balances.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Saldo Awal Lama">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Saldo Awal Lama</span>
                        </a>
                        @endif

                        <a href="{{ route('stock_opnames.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('stock_opnames.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Stock Opname (Audit)">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Stock Opname</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500" :class="sidebarCollapsed ? 'hidden' : 'block'">Transaksi</p>

                        <a href="{{ route('procurements.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('procurements.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Pengadaan (Masuk)">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Pengadaan (Masuk)</span>
                        </a>

                        <a href="{{ route('item_exits.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('item_exits.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="ATK & Bahan Keluar">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">ATK &amp; Bahan Keluar</span>
                        </a>

                        <a href="{{ route('asset_mutations.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_mutations.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Mutasi Aset (BAST)">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Mutasi Aset (BAST)</span>
                        </a>

                        <a href="{{ route('asset_loans.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_loans.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Peminjaman Alat">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Peminjaman Alat</span>
                        </a>

                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500" :class="sidebarCollapsed ? 'hidden' : 'block'">Dokumen &amp; Laporan</p>

                        <a href="{{ route('kir.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('kir.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Cetak KIR F4">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Cetak KIR F4</span>
                        </a>

                        <a href="{{ route('reports.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('reports.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Laporan & Ekspor">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Laporan &amp; Ekspor</span>
                        </a>

                        @if(Auth::user()->isAdmin())
                        <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500" :class="sidebarCollapsed ? 'hidden' : 'block'">Administrasi</p>

                        <div x-data="{ masterOpen: $persist(false).as('asetra-master-open') }">
                            <button @click="masterOpen = !masterOpen"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-medium text-slate-300/90 hover:bg-white/[0.06] hover:text-white transition-all duration-150"
                                    :class="sidebarCollapsed ? 'justify-center' : ''" title="Data Master & Admin">
                                <div class="flex items-center">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.58 4 8 4s8-1.79 8-4M4 7c0-2.21 3.58-4 8-4s8 1.79 8 4m0 5c0 2.21-3.58 4-8 4s-8-1.79-8-4" /></svg>
                                    <span class="ml-3 text-left" :class="sidebarCollapsed ? 'hidden' : ''">Data Master &amp; Admin</span>
                                </div>
                                <svg class="h-4 w-4 transform transition-transform duration-200" :class="[masterOpen ? 'rotate-180' : '', sidebarCollapsed ? 'hidden' : '']" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="masterOpen && !sidebarCollapsed" class="pl-8 pr-2 mt-1 space-y-0.5" x-cloak>
                                <a href="{{ route('categories.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('categories.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Kategori</a>
                                <a href="{{ route('suppliers.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('suppliers.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Supplier</a>
                                <a href="{{ route('locations.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('locations.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Ruangan / Lab / Kelas</a>
                                <a href="{{ route('funding_sources.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('funding_sources.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Sumber Dana</a>
                                <a href="{{ route('users.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('users.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Akun Petugas</a>
                                <a href="{{ route('settings.school.edit') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('settings.school.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Sekolah &amp; Kop KIR</a>
                                <a href="{{ route('gallery.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('gallery.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Galeri Dokumentasi</a>
                                <a href="{{ route('activity_logs.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('activity_logs.*') ? 'text-sky-400 font-semibold bg-white/[0.04]' : 'text-slate-400 hover:text-white' }}">Log Aktivitas</a>
                            </div>
                        </div>
                        @endif
                    </nav>

                    @if(Auth::user()->isAdmin())
                    <div class="pt-3 border-t border-white/[0.07]">
                        <a href="{{ route('backup.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('backup.*') ? $desktopActive : $desktopIdle }}"
                           :class="sidebarCollapsed ? 'justify-center' : ''" title="Backup Sistem">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            <span class="ml-3" :class="sidebarCollapsed ? 'hidden' : ''">Backup Sistem</span>
                        </a>
                    </div>
                    @endif
                </div>
            </aside>

            <!-- SIDEBAR: MOBILE OFF-CANVAS -->
            <div x-show="mobileSidebarOpen" class="fixed inset-0 z-40 md:hidden flex" x-cloak>
                <div @click="mobileSidebarOpen = false" x-show="mobileSidebarOpen"
                     x-transition:enter="transition-opacity ease-linear duration-200"
                     x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity ease-linear duration-200"
                     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm"></div>

                <div x-show="mobileSidebarOpen"
                     x-transition:enter="transition ease-in-out duration-200 transform"
                     x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                     x-transition:leave="transition ease-in-out duration-200 transform"
                     x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                     class="relative flex-1 flex flex-col max-w-xs w-full bg-[#0B1120] text-slate-300">

                    <div class="h-16 flex items-center justify-between px-4 border-b border-white/[0.07]">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                            <div class="p-1.5 bg-white/10 rounded-xl border border-white/10 shrink-0">
                                <img src="{{ asset('logo.png') }}" class="h-6 w-6 object-contain" width="24" height="24" alt="ASETRA">
                            </div>
                            <div>
                                <span class="font-extrabold text-base tracking-wider text-white block leading-none">ASETRA</span>
                                <span class="text-[10px] font-semibold text-sky-400 tracking-widest uppercase block mt-1 leading-none">SMKN 3 PALU</span>
                            </div>
                        </a>
                        <button @click="mobileSidebarOpen = false" aria-label="Tutup menu navigasi" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.08]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                        <a href="{{ route('dashboard') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('dashboard') ? $desktopActive : $desktopIdle }}">Dashboard</a>
                        <a href="{{ route('items.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('items.*') ? $desktopActive : $desktopIdle }}">Katalog Barang</a>
                        <a href="{{ route('asset_units.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_units.*') ? $desktopActive : $desktopIdle }}">Unit Aset &amp; QR</a>
                        @if(Auth::user()->canOperate())
                            <a href="{{ route('opening_balances.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('opening_balances.*') ? $desktopActive : $desktopIdle }}">Saldo Awal Lama</a>
                        @endif
                        <a href="{{ route('stock_opnames.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('stock_opnames.*') ? $desktopActive : $desktopIdle }}">Stock Opname</a>
                        <a href="{{ route('procurements.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('procurements.*') ? $desktopActive : $desktopIdle }}">Pengadaan (Masuk)</a>
                        <a href="{{ route('item_exits.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('item_exits.*') ? $desktopActive : $desktopIdle }}">ATK &amp; Bahan Keluar</a>
                        <a href="{{ route('asset_mutations.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_mutations.*') ? $desktopActive : $desktopIdle }}">Mutasi Aset (BAST)</a>
                        <a href="{{ route('asset_loans.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_loans.*') ? $desktopActive : $desktopIdle }}">Peminjaman Alat</a>
                        <a href="{{ route('kir.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('kir.*') ? $desktopActive : $desktopIdle }}">Cetak KIR F4</a>
                        <a href="{{ route('reports.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('reports.*') ? $desktopActive : $desktopIdle }}">Laporan &amp; Ekspor</a>

                        @if(Auth::user()->isAdmin())
                        <div class="pt-3 mt-3 border-t border-white/[0.07] space-y-1">
                            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Administrasi</p>
                            <a href="{{ route('categories.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('categories.*') ? $desktopActive : $desktopIdle }}">Kategori</a>
                            <a href="{{ route('suppliers.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('suppliers.*') ? $desktopActive : $desktopIdle }}">Supplier</a>
                            <a href="{{ route('locations.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('locations.*') ? $desktopActive : $desktopIdle }}">Ruangan / Lab / Kelas</a>
                            <a href="{{ route('funding_sources.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('funding_sources.*') ? $desktopActive : $desktopIdle }}">Sumber Dana</a>
                            <a href="{{ route('users.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('users.*') ? $desktopActive : $desktopIdle }}">Akun Petugas</a>
                            <a href="{{ route('settings.school.edit') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('settings.school.*') ? $desktopActive : $desktopIdle }}">Sekolah &amp; Kop KIR</a>
                            <a href="{{ route('gallery.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('gallery.*') ? $desktopActive : $desktopIdle }}">Galeri Dokumentasi</a>
                            <a href="{{ route('activity_logs.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('activity_logs.*') ? $desktopActive : $desktopIdle }}">Log Aktivitas</a>
                            <a href="{{ route('backup.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('backup.*') ? $desktopActive : $desktopIdle }}">Backup Sistem</a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- MAIN CONTENT AREA -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Sticky Frosted Topbar -->
                <header class="sticky top-0 z-30 h-16 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between px-4 md:px-6">
                    <div class="flex items-center gap-3 min-w-0">
                        <button @click="mobileSidebarOpen = true" aria-label="Buka menu navigasi" class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        </button>
                        <h2 class="font-bold tracking-tight text-base md:text-lg text-slate-900 dark:text-white truncate">
                            @yield('page_title', 'ASETRA')
                        </h2>
                        @if($schoolSetting?->active_semester)
                            <span class="hidden lg:inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700">
                                {{ $schoolSetting->active_semester }}
                            </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <!-- Dark Mode Toggle -->
                        <button type="button" @click="darkMode = !darkMode" aria-label="Ubah mode tampilan terang atau gelap" title="Mode Terang / Gelap"
                                class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 focus:outline-none transition">
                            <svg x-show="!darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg x-show="darkMode" x-cloak class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>

                        <!-- Notifications Dropdown -->
                        <div x-data="{ notificationsOpen: false }" class="relative">
                            <button @click="notificationsOpen = !notificationsOpen" aria-label="Buka notifikasi stok menipis"
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none relative transition">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($lowStockItemsCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-rose-600 text-white text-[10px] font-bold ring-2 ring-white dark:ring-slate-900 tabular-nums">
                                        {{ $lowStockItemsCount }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="notificationsOpen" @click.outside="notificationsOpen = false"
                                 class="absolute -right-12 sm:right-0 mt-2 w-[calc(100vw-2rem)] sm:w-80 max-w-80 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200 dark:border-slate-800 py-2 z-50"
                                 x-cloak>
                                <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <span class="font-bold text-xs uppercase tracking-wider text-slate-600 dark:text-slate-300">Notifikasi Stok</span>
                                    @if($lowStockItemsCount > 0)
                                        <span class="text-[11px] font-semibold text-rose-600 tabular-nums">{{ $lowStockItemsCount }} item</span>
                                    @endif
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    @if($lowStockItemsCount > 0)
                                        <a href="{{ route('items.index', ['low_stock' => 1]) }}" class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-start gap-3 transition">
                                            <div class="p-1.5 bg-rose-100 text-rose-600 rounded-xl shrink-0">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-slate-900 dark:text-white">Stok ATK / Bahan Menipis</p>
                                                <p class="text-xs text-slate-500 mt-0.5">Ada {{ $lowStockItemsCount }} barang habis pakai di bawah batas minimal.</p>
                                                <span class="text-xs text-sky-600 font-semibold mt-1 inline-block">Tinjau Sekarang</span>
                                            </div>
                                        </a>
                                    @else
                                        <div class="px-4 py-6 text-center text-xs text-slate-400">
                                            Seluruh stok ATK &amp; bahan aman.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown -->
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button aria-label="Menu akun pengguna" class="min-h-[44px] sm:min-h-[38px] flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-50 text-xs font-semibold text-slate-700 dark:text-slate-200 transition">
                                    <div class="h-7 w-7 rounded-lg bg-slate-900 dark:bg-sky-600 text-white flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="hidden sm:inline-block max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                                    <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-700">
                                    <span class="block text-[11px] text-slate-400">Nama Akun</span>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</span>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-sky-700 rounded-md">
                                        {{ Auth::user()->role }}
                                    </span>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                        Keluar Aplikasi
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </header>

                @isset($header)
                    <div class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 py-4 px-6">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Main Content Area -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 md:p-6 lg:p-7">
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.200ms class="mb-5 flex items-center p-4 bg-emerald-50 border border-emerald-200 rounded-2xl shadow-sm text-emerald-900 dark:bg-emerald-950/30 dark:border-emerald-800 dark:text-emerald-300" role="alert">
                            <svg class="h-5 w-5 shrink-0 mr-2.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                            <button @click="show = false" aria-label="Tutup notifikasi sukses" class="ml-auto min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-emerald-100">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.200ms class="mb-5 flex items-center p-4 bg-rose-50 border border-rose-200 rounded-2xl shadow-sm text-rose-900 dark:bg-rose-950/30 dark:border-rose-800 dark:text-rose-300" role="alert">
                            <svg class="h-5 w-5 shrink-0 mr-2.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                            <button @click="show = false" aria-label="Tutup notifikasi error" class="ml-auto min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-rose-100">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.200ms class="mb-5 p-4 bg-rose-50 border border-rose-200 rounded-2xl shadow-sm text-rose-900 dark:bg-rose-950/30 dark:border-rose-800 dark:text-rose-300" role="alert">
                            <div class="flex items-start gap-2.5">
                                <svg class="h-5 w-5 shrink-0 mt-0.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <div class="flex-1 text-sm">
                                    <p class="font-bold">Terdapat kesalahan pada isian formulir:</p>
                                    <ul class="mt-1 list-disc pl-5 space-y-0.5 text-xs">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <button @click="show = false" aria-label="Tutup daftar error validasi" class="min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-rose-100">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
