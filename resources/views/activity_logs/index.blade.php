<x-app-layout>
    @section('page_title', 'Log Aktivitas Audit Trail')

    <div class="space-y-6">
        <x-admin-header
            eyebrow="Manajemen Admin · Audit Trail"
            title="Riwayat Aktivitas Petugas & Sistem"
            subtitle="Rekaman kronologis login, perubahan master data, pengadaan, mutasi aset, dan pengunduhan arsip untuk akuntabilitas Sarpras SMKN 3 Palu." />

        {{-- Summary KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Rekaman</span>
                    <div class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">{{ number_format($stats['total'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Seluruh event tersimpan</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Aktivitas Hari Ini</span>
                    <div class="p-2 rounded-xl bg-sky-50 dark:bg-sky-950/50 text-sky-600 dark:text-sky-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-sky-600 dark:text-sky-400 tabular-nums">{{ number_format($stats['today'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-1">{{ \Carbon\Carbon::today()->translatedFormat('d M Y') }}</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Event Autentikasi</span>
                    <div class="p-2 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tabular-nums">{{ number_format($stats['auth_events'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Riwayat masuk &amp; keluar sesi</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Petugas Aktif</span>
                    <div class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ number_format($stats['active_actors'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Pengguna aktif hari ini</p>
            </div>
        </div>

        {{-- Filter & Log Table --}}
        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('activity_logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    <select name="user_id" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">Semua Petugas</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>

                    <select name="action" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $act)
                            <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
                        @endforeach
                    </select>

                    <input type="date" name="start_date" value="{{ request('start_date') }}" aria-label="Dari tanggal"
                           class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">

                    <input type="date" name="end_date" value="{{ request('end_date') }}" aria-label="Sampai tanggal"
                           class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">

                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">
                            Filter
                        </button>
                        @if(request()->anyFilled(['user_id', 'action', 'start_date', 'end_date']))
                            <a href="{{ route('activity_logs.index') }}" class="px-3.5 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-slate-50/90 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Petugas</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Deskripsi &amp; Konteks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($logs as $log)
                            @php
                                $actorName = $log->user?->name ?? 'Sistem';
                                $actorInitials = collect(explode(' ', trim($actorName)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                    ->implode('');

                                $actionClass = match (true) {
                                    str_starts_with($log->action, 'auth.') => 'bg-sky-50 text-sky-700 border-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-800',
                                    str_contains($log->action, 'create') || str_contains($log->action, 'store') => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800',
                                    str_contains($log->action, 'update') || str_contains($log->action, 'toggle') => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800',
                                    str_contains($log->action, 'delete') || str_contains($log->action, 'destroy') => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700',
                                };
                                $ip = is_array($log->properties) ? ($log->properties['ip'] ?? null) : null;
                            @endphp
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-xs font-mono font-semibold text-slate-700 dark:text-slate-200 tabular-nums">{{ $log->created_at?->format('d/m/Y H:i:s') }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $log->created_at?->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <span class="h-7 w-7 rounded-lg bg-[#0B1120] text-sky-400 text-[10px] font-bold flex items-center justify-center shrink-0">
                                            {{ $actorInitials ?: 'S' }}
                                        </span>
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white">{{ $actorName }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg border text-[11px] font-mono font-semibold {{ $actionClass }}">
                                        {{ $log->action }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700 dark:text-slate-300">
                                    <p>{{ $log->description }}</p>
                                    @if($ip)
                                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[10px] font-mono text-slate-500 dark:text-slate-400">
                                            IP: {{ $ip }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <x-empty-state title="Belum ada log aktivitas" description="Aktivitas petugas akan terekam otomatis saat login, transaksi, atau pembaruan data." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
