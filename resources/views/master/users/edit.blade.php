<x-app-layout>
    @section('page_title', 'Ubah Akun Petugas')

    <div class="space-y-6">
        <x-admin-header
            eyebrow="Manajemen Admin · Ubah Pengguna"
            title="Ubah Akun: {{ $user->name }}"
            subtitle="Perbarui peran, identitas login, status aktif, atau atur ulang kata sandi pengguna.">
            <x-slot:actions>
                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 border border-white/15 text-white text-xs font-semibold rounded-xl hover:bg-white/15 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </x-slot:actions>
        </x-admin-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
                <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Identitas &amp; Hak Akses</h2>
                    </div>

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Nama Lengkap *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="username" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Username *</label>
                            <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required
                                   class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white font-mono focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @error('username')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Email *</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                                   class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Peran (Role) *</label>
                        <select id="role" name="role" required class="w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @foreach(\App\Models\User::ROLES as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" @selected(old('role', $user->role) === $roleKey)>{{ $roleLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Reset Kata Sandi (Opsional)</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Kata Sandi Baru</label>
                                <input id="password" type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Konfirmasi Kata Sandi</label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Akun Aktif</span>
                    </label>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <a href="{{ route('users.index') }}" class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">Perbarui Akun</button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#0B1120] text-white rounded-2xl p-6 border border-slate-800 shadow-sm space-y-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#E5A93B]">Matriks Hak Akses</span>
                        <h3 class="text-base font-bold mt-1">Ringkasan Wewenang Peran</h3>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <span class="font-bold text-amber-300 block">Admin</span>
                            <p class="text-slate-300 mt-1">Kendali penuh seluruh transaksi, user, data master, pengaturan KIR, galeri, log audit, dan backup.</p>
                        </div>
                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <span class="font-bold text-emerald-300 block">Operator</span>
                            <p class="text-slate-300 mt-1">Transaksi pengadaan, pengeluaran ATK/bahan, mutasi BAST, peminjaman, opname, serta cetak KIR &amp; laporan.</p>
                        </div>
                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <span class="font-bold text-sky-300 block">Viewer (Kepala Sekolah)</span>
                            <p class="text-slate-300 mt-1">Akses baca seluruh inventaris &amp; ekspor laporan/KIR tanpa tombol ubah atau hapus data.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
