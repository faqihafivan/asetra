<x-app-layout>
    @section('page_title', 'Manajemen Akun Pengguna')

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Administrasi / Akun Pengguna</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white mt-0.5">Manajemen Akun Petugas &amp; Pemantau</h1>
            </div>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-slate-900 dark:bg-sky-600 rounded-xl font-semibold text-xs text-white hover:bg-slate-800 dark:hover:bg-sky-500 shadow-sm transition">
                <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pengguna
            </a>
        </div>

        <div class="bg-white dark:bg-slate-900 shadow-sm rounded-2xl overflow-hidden border border-slate-200/80 dark:border-slate-800">
            <div class="p-5 border-b border-slate-200 dark:border-slate-800">
                <form action="{{ route('users.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, username, email..." class="w-full max-w-xs px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                    <select name="role" class="px-3 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">Semua Peran</option>
                        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                        <option value="operator" @selected(request('role') === 'operator')>Operator</option>
                        <option value="viewer" @selected(request('role') === 'viewer')>Viewer (Kepala Sekolah)</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-xl text-xs font-semibold hover:bg-sky-700 shadow-sm transition">Filter</button>
                    @if(request()->anyFilled(['search', 'role']))
                        <a href="{{ route('users.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-700">Reset</a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                    <thead class="bg-slate-50/80 dark:bg-slate-800/60">
                        <tr>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Nama &amp; Username</th>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Peran</th>
                            <th class="px-6 py-3 text-center text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 bg-white dark:bg-slate-900">
                        @forelse($users as $user)
                            @php
                                $roleBadge = match($user->role) {
                                    'admin' => 'bg-indigo-100 text-indigo-800',
                                    'viewer' => 'bg-sky-100 text-sky-800',
                                    default => 'bg-emerald-100 text-emerald-800',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-white">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ '@' . ($user->username ?? '-') }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge }}">
                                        {{ \App\Models\User::ROLES[$user->role] ?? ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right text-sm space-x-2 whitespace-nowrap">
                                    <a href="{{ route('users.edit', $user) }}" class="text-sky-600 hover:underline font-medium">Ubah</a>
                                    @if($user->id !== Auth::id())
                                        <form action="{{ route('users.toggle-active', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-amber-600 hover:underline font-medium">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pengguna ini? Riwayat transaksi tetap terjaga.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:underline font-medium">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <x-empty-state title="Belum ada data pengguna" description="Tambahkan akun petugas gudang atau akun pemantau Kepala Sekolah." :actionUrl="route('users.create')" actionLabel="Tambah Pengguna" />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800">{{ $users->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
