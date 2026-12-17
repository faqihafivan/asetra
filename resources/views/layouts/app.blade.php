<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{ darkMode: $persist(false).as('asetra-dark-mode') }"
      x-init="$watch('darkMode', v => document.documentElement.classList.toggle('dark', v))"
      :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ASETRA') }} — SMKN 3 Palu</title>

        {{-- Synchronous pre-paint bootstrap prevents sidebar/theme FOUC glitch across page loads --}}
        <script>
            (function () {
                var root = document.documentElement;
                root.classList.add('asetra-preload');
                try {
                    if (localStorage.getItem('asetra-dark-mode') === 'true') {
                        root.classList.add('dark');
                    }
                    if (localStorage.getItem('asetra-sidebar-collapsed') === 'true') {
                        root.classList.add('sidebar-is-collapsed');
                    }
                    var isMasterRoute = {{ request()->routeIs('categories.*', 'suppliers.*', 'locations.*', 'funding_sources.*') ? 'true' : 'false' }};
                    if (isMasterRoute || localStorage.getItem('asetra-master-open') === 'true') {
                        root.classList.add('master-is-open');
                    }
                } catch (e) {}
            })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body {
                font-family: 'Plus Jakarta Sans', 'Segoe UI Variable', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#F6F7F9] text-slate-900 dark:bg-slate-950 dark:text-slate-100"
          x-data="{
              sidebarCollapsed: $persist(false).as('asetra-sidebar-collapsed'),
              mobileSidebarOpen: false,
              toggleSidebar() {
                  this.sidebarCollapsed = !this.sidebarCollapsed;
                  document.documentElement.classList.toggle('sidebar-is-collapsed', this.sidebarCollapsed);
              }
          }"
          x-init="document.documentElement.classList.toggle('sidebar-is-collapsed', sidebarCollapsed)">

        <div id="asetra-nav-progress" aria-hidden="true"></div>

        @php
            $schoolSetting ??= null;
            $lowStockItemsCount ??= 0;
            $isMasterRoute = request()->routeIs('categories.*', 'suppliers.*', 'locations.*', 'funding_sources.*');
            $desktopLinkBase = 'sidebar-link flex items-center px-3 py-2 rounded-xl text-[13px] font-medium transition-colors duration-150';
            $desktopActive = 'bg-sky-500/15 text-sky-300 border border-sky-400/25 shadow-[inset_3px_0_0_#38BDF8] font-semibold';
            $desktopIdle = 'text-slate-300/90 hover:bg-white/[0.06] hover:text-white border border-transparent';

            $userRole = Auth::user()->role;
            $userInitials = collect(explode(' ', trim(Auth::user()->name)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                ->implode('');
            $profileBadgeClass = match($userRole) {
                'admin' => 'bg-[#0B1120] text-[#E5A93B] ring-1 ring-amber-400/40 dark:bg-slate-800',
                'viewer' => 'bg-sky-600 text-white',
                default => 'bg-emerald-600 text-white',
            };
            $roleShortLabel = match($userRole) {
                'admin' => 'Administrator',
                'viewer' => 'Pemantau (Kepsek)',
                default => 'Operator Gudang',
            };
        @endphp

        <div class="min-h-screen flex flex-col md:flex-row">

            <!-- SIDEBAR: DESKTOP STICKY (DEEP MIDNIGHT NAVY) -->
            <aside id="asetra-sidebar"
                   class="hidden md:flex md:sticky md:top-0 md:h-dvh flex-col flex-shrink-0 bg-[#0B1120] text-slate-300 border-r border-slate-800/90">
                <!-- Sidebar Header -->
                <div class="sidebar-header-inner h-16 px-4 flex items-center justify-between border-b border-white/[0.07] shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                        <div class="p-1 bg-white/95 rounded-xl ring-1 ring-white/20 shadow-sm shrink-0">
                            <img src="{{ asset('logo.png') }}" class="h-6 w-6 object-contain" width="24" height="24" alt="ASETRA">
                        </div>
                        <div class="sidebar-brand-text min-w-0">
                            <span class="font-extrabold text-base tracking-wider text-white block leading-none">ASETRA</span>
                            <span class="text-[10px] font-semibold text-sky-400/90 tracking-widest uppercase block mt-1 leading-none">SMKN 3 PALU</span>
                        </div>
                    </a>

                    <button type="button"
                            @click="toggleSidebar()"
                            aria-label="Ciutkan atau lebarkan sidebar"
                            title="Ciutkan / Lebarkan Sidebar"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.08] focus:outline-none transition-colors shrink-0">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path class="sidebar-icon-collapse" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                            <path class="sidebar-icon-expand" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>

                <!-- Sidebar Navigation -->
                <div class="flex-1 flex flex-col justify-between overflow-y-auto px-3 py-4 space-y-5">
                    <nav class="space-y-1">
                        <p class="sidebar-section-title px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Utama</p>

                        <a href="{{ route('dashboard') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('dashboard') ? $desktopActive : $desktopIdle }}"
                           title="Dashboard">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            <span class="sidebar-label ml-3">Dashboard</span>
                        </a>

                        <p class="sidebar-section-title px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Inventaris &amp; Aset</p>

                        <a href="{{ route('items.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('items.*') ? $desktopActive : $desktopIdle }}"
                           title="Katalog Barang">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <span class="sidebar-label ml-3">Katalog Barang</span>
                        </a>

                        <a href="{{ route('asset_units.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_units.*') ? $desktopActive : $desktopIdle }}"
                           title="Unit Aset & QR">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            <span class="sidebar-label ml-3">Unit Aset &amp; QR</span>
                        </a>

                        @if(Auth::user()->canOperate())
                        <a href="{{ route('opening_balances.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('opening_balances.*') ? $desktopActive : $desktopIdle }}"
                           title="Saldo Awal Lama">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                            <span class="sidebar-label ml-3">Saldo Awal Lama</span>
                        </a>
                        @endif

                        <a href="{{ route('stock_opnames.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('stock_opnames.*') ? $desktopActive : $desktopIdle }}"
                           title="Stock Opname">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                            <span class="sidebar-label ml-3">Stock Opname</span>
                        </a>

                        <p class="sidebar-section-title px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Transaksi</p>

                        <a href="{{ route('procurements.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('procurements.*') ? $desktopActive : $desktopIdle }}"
                           title="Pengadaan (Masuk)">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="sidebar-label ml-3">Pengadaan (Masuk)</span>
                        </a>

                        <a href="{{ route('item_exits.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('item_exits.*') ? $desktopActive : $desktopIdle }}"
                           title="ATK & Bahan Keluar">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="sidebar-label ml-3">ATK &amp; Bahan Keluar</span>
                        </a>

                        <a href="{{ route('asset_mutations.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_mutations.*') ? $desktopActive : $desktopIdle }}"
                           title="Mutasi Aset (BAST)">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                            <span class="sidebar-label ml-3">Mutasi Aset (BAST)</span>
                        </a>

                        <a href="{{ route('asset_loans.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('asset_loans.*') ? $desktopActive : $desktopIdle }}"
                           title="Peminjaman Alat">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="sidebar-label ml-3">Peminjaman Alat</span>
                        </a>

                        <p class="sidebar-section-title px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Dokumen &amp; Laporan</p>

                        <a href="{{ route('kir.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('kir.*') ? $desktopActive : $desktopIdle }}"
                           title="Cetak KIR F4">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <span class="sidebar-label ml-3">Cetak KIR F4</span>
                        </a>

                        <a href="{{ route('reports.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('reports.*') ? $desktopActive : $desktopIdle }}"
                           title="Laporan & Ekspor">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <span class="sidebar-label ml-3">Laporan &amp; Ekspor</span>
                        </a>

                        @if(Auth::user()->isAdmin())
                        <p class="sidebar-section-title px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Data Master</p>

                        <div x-data="{
                                 masterOpen: $persist({{ $isMasterRoute ? 'true' : 'false' }}).as('asetra-master-open'),
                                 toggleMaster() {
                                     this.masterOpen = !this.masterOpen;
                                     document.documentElement.classList.toggle('master-is-open', this.masterOpen);
                                 }
                             }"
                             x-init="if ({{ $isMasterRoute ? 'true' : 'false' }}) { masterOpen = true; } document.documentElement.classList.toggle('master-is-open', masterOpen);">
                            <button type="button"
                                    @click="toggleMaster()"
                                    class="sidebar-master-btn w-full flex items-center justify-between px-3 py-2 rounded-xl text-[13px] font-medium transition-colors duration-150 {{ $isMasterRoute ? 'bg-white/[0.06] text-white' : 'text-slate-300/90 hover:bg-white/[0.06] hover:text-white' }}"
                                    title="Referensi Master">
                                <div class="flex items-center">
                                    <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.58 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.58 4 8 4s8-1.79 8-4M4 7c0-2.21 3.58-4 8-4s8 1.79 8 4m0 5c0 2.21-3.58 4-8 4s-8-1.79-8-4" /></svg>
                                    <span class="sidebar-label ml-3 text-left">Referensi Master</span>
                                </div>
                                <svg class="sidebar-master-chevron h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="sidebar-master-panel pl-8 pr-2 mt-1 space-y-0.5">
                                <a href="{{ route('categories.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('categories.*') ? 'text-sky-300 font-semibold bg-sky-500/15' : 'text-slate-400 hover:text-white' }}">Kategori</a>
                                <a href="{{ route('locations.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('locations.*') ? 'text-sky-300 font-semibold bg-sky-500/15' : 'text-slate-400 hover:text-white' }}">Ruangan / Bengkel</a>
                                <a href="{{ route('funding_sources.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('funding_sources.*') ? 'text-sky-300 font-semibold bg-sky-500/15' : 'text-slate-400 hover:text-white' }}">Sumber Dana</a>
                                <a href="{{ route('suppliers.index') }}" class="block px-3 py-1.5 rounded-lg text-xs {{ request()->routeIs('suppliers.*') ? 'text-sky-300 font-semibold bg-sky-500/15' : 'text-slate-400 hover:text-white' }}">Supplier</a>
                            </div>
                        </div>

                        <p class="sidebar-section-title px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Manajemen Admin</p>

                        <a href="{{ route('users.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('users.*') ? $desktopActive : $desktopIdle }}"
                           title="Akun Petugas">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <span class="sidebar-label ml-3">Akun Petugas</span>
                        </a>

                        <a href="{{ route('settings.school.edit') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('settings.school.*') ? $desktopActive : $desktopIdle }}"
                           title="Sekolah & Kop KIR">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                            <span class="sidebar-label ml-3">Sekolah &amp; Kop KIR</span>
                        </a>

                        <a href="{{ route('gallery.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('gallery.*') ? $desktopActive : $desktopIdle }}"
                           title="Galeri Dokumentasi">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="sidebar-label ml-3">Galeri Dokumentasi</span>
                        </a>

                        <a href="{{ route('activity_logs.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('activity_logs.*') ? $desktopActive : $desktopIdle }}"
                           title="Log Aktivitas">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            <span class="sidebar-label ml-3">Log Aktivitas</span>
                        </a>
                        @endif
                    </nav>

                    <div class="pt-3 border-t border-white/[0.07] space-y-2.5">
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('backup.index') }}"
                           class="{{ $desktopLinkBase }} {{ request()->routeIs('backup.*') ? $desktopActive : $desktopIdle }}"
                           title="Backup Sistem">
                            <svg class="h-4.5 w-4.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            <span class="sidebar-label ml-3">Backup Sistem</span>
                        </a>
                        @endif

                        <div class="sidebar-footer-meta px-3 py-1.5 flex items-center justify-between text-[10px] font-mono text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Proxmox LAN
                            </span>
                            <span>v2.2</span>
                        </div>
                    </div>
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
                            <div class="p-1 bg-white/95 rounded-xl ring-1 ring-white/20 shadow-sm shrink-0">
                                <img src="{{ asset('logo.png') }}" class="h-6 w-6 object-contain" width="24" height="24" alt="ASETRA">
                            </div>
                            <div>
                                <span class="font-extrabold text-base tracking-wider text-white block leading-none">ASETRA</span>
                                <span class="text-[10px] font-semibold text-sky-400 tracking-widest uppercase block mt-1 leading-none">SMKN 3 PALU</span>
                            </div>
                        </a>
                        <button type="button" @click="mobileSidebarOpen = false" aria-label="Tutup menu navigasi" class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-slate-400 hover:text-white hover:bg-white/[0.08]">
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
                            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Data Master</p>
                            <a href="{{ route('categories.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('categories.*') ? $desktopActive : $desktopIdle }}">Kategori</a>
                            <a href="{{ route('locations.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('locations.*') ? $desktopActive : $desktopIdle }}">Ruangan / Bengkel</a>
                            <a href="{{ route('funding_sources.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('funding_sources.*') ? $desktopActive : $desktopIdle }}">Sumber Dana</a>
                            <a href="{{ route('suppliers.index') }}" class="{{ $desktopLinkBase }} {{ request()->routeIs('suppliers.*') ? $desktopActive : $desktopIdle }}">Supplier</a>

                            <p class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500">Manajemen Admin</p>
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
                <!-- Executive Sticky Top Navbar -->
                <header class="sticky top-0 z-30 h-16 bg-white/90 dark:bg-[#0B1120]/90 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800/90 flex items-center justify-between px-4 md:px-6">
                    <div class="flex items-center gap-3 min-w-0">
                        <button type="button" @click="mobileSidebarOpen = true" aria-label="Buka menu navigasi" class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        </button>
                        <h2 class="font-bold tracking-tight text-base md:text-lg text-slate-900 dark:text-white truncate">
                            @yield('page_title', 'ASETRA')
                        </h2>
                        @if($schoolSetting?->active_semester)
                            <span class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200/80 dark:bg-slate-800/80 dark:text-slate-200 dark:border-slate-700 shrink-0">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#E5A93B]"></span>
                                {{ $schoolSetting->active_semester }}
                            </span>
                        @endif
                        <span class="hidden xl:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/40 border border-slate-200/60 dark:border-slate-800 shrink-0">
                            {{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-2.5">
                        {{-- Quick Actions Dropdown (Admin & Operator) --}}
                        @if(Auth::user()->canOperate())
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button type="button"
                                        aria-label="Menu Aksi Cepat"
                                        class="h-10 inline-flex items-center gap-1.5 px-3 rounded-xl bg-[#0B1120] hover:bg-slate-800 dark:bg-sky-600 dark:hover:bg-sky-500 text-white text-xs font-semibold shadow-sm transition-colors">
                                    <svg class="h-4 w-4 text-sky-400 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span class="hidden sm:inline">Aksi Cepat</span>
                                    <svg class="h-3.5 w-3.5 text-slate-400 dark:text-sky-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Jalan Pintas Operasional</span>
                                </div>
                                <x-dropdown-link :href="route('procurements.create')">+ Catat Pengadaan Masuk</x-dropdown-link>
                                <x-dropdown-link :href="route('item_exits.create')">- ATK &amp; Bahan Keluar</x-dropdown-link>
                                <x-dropdown-link :href="route('asset_mutations.create')">Mutasi Aset (BAST)</x-dropdown-link>
                                <x-dropdown-link :href="route('asset_loans.create')">Peminjaman Alat</x-dropdown-link>
                                <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
                                <x-dropdown-link :href="route('kir.index')">Cetak KIR F4</x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                        @endif

                        <!-- Dark Mode Toggle (CSS-first dark:hidden / hidden dark:block prevents flash) -->
                        <button type="button" @click="darkMode = !darkMode" aria-label="Ubah mode tampilan terang atau gelap" title="Mode Terang / Gelap"
                                class="h-10 w-10 inline-flex items-center justify-center rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/80 text-slate-600 hover:text-slate-900 hover:bg-slate-50 dark:text-amber-400 dark:hover:bg-slate-800 focus:outline-none transition-colors">
                            <svg class="h-4.5 w-4.5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg class="h-4.5 w-4.5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>

                        <!-- Notifications Dropdown -->
                        <div x-data="{ notificationsOpen: false }" class="relative">
                            <button type="button" @click="notificationsOpen = !notificationsOpen" aria-label="Buka notifikasi stok menipis"
                                    class="h-10 w-10 inline-flex items-center justify-center rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/80 text-slate-600 hover:text-slate-900 hover:bg-slate-50 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 focus:outline-none relative transition-colors">
                                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if($lowStockItemsCount > 0)
                                    <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 flex items-center justify-center rounded-full bg-rose-600 text-white text-[10px] font-bold ring-2 ring-white dark:ring-[#0B1120] tabular-nums">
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
                                            <div class="p-1.5 bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 rounded-xl shrink-0">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-slate-900 dark:text-white">Stok ATK / Bahan Menipis</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Ada {{ $lowStockItemsCount }} barang habis pakai di bawah batas minimal.</p>
                                                <span class="text-xs text-sky-600 dark:text-sky-400 font-semibold mt-1 inline-block">Tinjau Sekarang</span>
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

                        <!-- Executive User Profile Dropdown -->
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button type="button" aria-label="Menu akun pengguna" class="h-10 flex items-center gap-2.5 pl-1.5 pr-2.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-800 text-xs text-slate-700 dark:text-slate-200 transition-colors">
                                    <div class="h-7 w-7 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 {{ $profileBadgeClass }}">
                                        {{ $userInitials ?: 'U' }}
                                    </div>
                                    <div class="hidden sm:block text-left min-w-0">
                                        <span class="block font-semibold text-slate-900 dark:text-white max-w-[135px] truncate leading-tight">{{ Auth::user()->name }}</span>
                                        <span class="block text-[10px] text-slate-400 leading-tight mt-0.5">{{ $roleShortLabel }}</span>
                                    </div>
                                    <svg class="h-3.5 w-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-800">
                                    <span class="block text-[11px] text-slate-400">Masuk sebagai</span>
                                    <span class="block text-sm font-semibold text-slate-900 dark:text-white truncate">{{ Auth::user()->name }}</span>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 rounded-md">
                                        {{ $roleShortLabel }}
                                    </span>
                                </div>
                                <x-dropdown-link :href="route('profile.edit')">Profil Saya</x-dropdown-link>
                                @if(Auth::user()->isAdmin())
                                    <x-dropdown-link :href="route('settings.school.edit')">Sekolah &amp; Kop KIR</x-dropdown-link>
                                @endif
                                <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600 dark:text-rose-400">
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
                            <button type="button" @click="show = false" aria-label="Tutup notifikasi sukses" class="ml-auto min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-emerald-100">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.200ms class="mb-5 flex items-center p-4 bg-rose-50 border border-rose-200 rounded-2xl shadow-sm text-rose-900 dark:bg-rose-950/30 dark:border-rose-800 dark:text-rose-300" role="alert">
                            <svg class="h-5 w-5 shrink-0 mr-2.5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                            <button type="button" @click="show = false" aria-label="Tutup notifikasi error" class="ml-auto min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-rose-100">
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
                                <button type="button" @click="show = false" aria-label="Tutup daftar error validasi" class="min-h-[44px] min-w-[44px] sm:min-h-0 sm:min-w-0 inline-flex items-center justify-center p-1.5 rounded-lg hover:bg-rose-100">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            function astraCameraCapture(config) {
                return {
                    preview: config.initialPreview || null,
                    errorMsg: '',
                    processing: false,
                    metaInfo: '',
                    handleFile(event) {
                        const file = event.target.files[0];
                        if (!file) return;

                        this.processing = true;
                        this.errorMsg = '';

                        const reader = new FileReader();
                        reader.onload = (e) => {
                            const img = new Image();
                            img.onload = () => {
                                const maxDim = 1280;
                                let width = img.width;
                                let height = img.height;

                                if (width > maxDim || height > maxDim) {
                                    if (width > height) {
                                        height = Math.round((height * maxDim) / width);
                                        width = maxDim;
                                    } else {
                                        width = Math.round((width * maxDim) / height);
                                        height = maxDim;
                                    }
                                }

                                const canvas = document.createElement('canvas');
                                canvas.width = width;
                                canvas.height = height;
                                const ctx = canvas.getContext('2d');
                                ctx.drawImage(img, 0, 0, width, height);

                                // Auto-Watermark Strip at bottom of image
                                const now = new Date();
                                const pad = (n) => String(n).padStart(2, '0');
                                const timestamp = `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}`;
                                const labelEl = config.labelInputSelector ? document.querySelector(config.labelInputSelector) : null;
                                const dynamicLabel = labelEl && labelEl.value ? labelEl.value : config.watermarkLabel;
                                const watermarkText = `${timestamp} | Petugas: ${config.officerName} | ${dynamicLabel}`;

                                const barHeight = Math.max(30, Math.round(height * 0.055));
                                ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
                                ctx.fillRect(0, height - barHeight, width, barHeight);

                                const fontSize = Math.max(11, Math.round(barHeight * 0.45));
                                ctx.font = `600 ${fontSize}px system-ui, -apple-system, sans-serif`;
                                ctx.fillStyle = '#ffffff';
                                ctx.textBaseline = 'middle';
                                ctx.fillText(watermarkText, 12, height - barHeight / 2, width - 24);

                                canvas.toBlob((blob) => {
                                    if (!blob) {
                                        this.errorMsg = 'Gagal memproses gambar.';
                                        this.processing = false;
                                        return;
                                    }

                                    const safeFile = new File([blob], (file.name.replace(/\.[^/.]+$/, '') || 'dokumentasi') + '.jpg', {
                                        type: 'image/jpeg',
                                        lastModified: Date.now()
                                    });

                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(safeFile);
                                    this.$refs.fileInput.files = dataTransfer.files;

                                    this.preview = canvas.toDataURL('image/jpeg', 0.78);
                                    const sizeKb = Math.round(safeFile.size / 1024);
                                    this.metaInfo = `Terkompresi: ${width}×${height}px (${sizeKb} KB) + Watermark otomatis`;
                                    this.processing = false;
                                }, 'image/jpeg', 0.78);
                            };
                            img.onerror = () => {
                                this.errorMsg = 'File gambar tidak valid atau rusak.';
                                this.processing = false;
                            };
                            img.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    },
                    clearPhoto() {
                        this.preview = null;
                        this.metaInfo = '';
                        this.$refs.fileInput.value = '';
                    }
                };
            }
        </script>
        @stack('scripts')
    </body>
</html>
