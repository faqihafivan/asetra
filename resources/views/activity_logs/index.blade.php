<x-app-layout>
    @section('page_title', 'Log Aktivitas Audit Trail')

    <div class="space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Administrasi / Audit Trail</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Riwayat Aktivitas Petugas</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-5 border-b border-gray-200 dark:border-gray-700">
                <form action="{{ route('activity_logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                    <select name="user_id" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Petugas</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }}</option>
                        @endforeach
                    </select>
                    <select name="action" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">Semua Aksi</option>
                        @foreach($actions as $act)
                            <option value="{{ $act }}" @selected(request('action') === $act)>{{ $act }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Filter</button>
                        @if(request()->anyFilled(['user_id', 'action', 'start_date', 'end_date']))
                            <a href="{{ route('activity_logs.index') }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm text-gray-600">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Petugas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @forelse($logs as $log)
                            <tr>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs text-gray-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap text-xs">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 font-mono">{{ $log->action }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-sm text-gray-700 dark:text-gray-300">{{ $log->description }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">Belum ada log aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
