<x-app-layout>
    @section('page_title', 'Tambah Akun Petugas')

    <div class="space-y-6">
        <x-admin-header
            eyebrow="Manajemen Admin · Tambah Pengguna"
            title="Tambah Akun Petugas Baru"
            subtitle="Registrasi publik dinonaktifkan. Akun baru langsung aktif dan tercatat dalam audit trail sistem.">
            <x-slot:actions>
                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white/10 border border-white/15 text-white text-xs font-semibold rounded-xl hover:bg-white/15 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </x-slot:actions>
        </x-admin-header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form Column --}}
            <div class="lg:col-span-7 bg-white dark:bg-slate-900 shadow-sm rounded-2xl p-6 border border-slate-200/80 dark:border-slate-800">
                <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="pb-3 border-b border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white">Identitas &amp; Hak Akses</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Isi nama lengkap, username unik untuk login cepat, dan peran petugas.</p>
                    </div>

                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Nama Lengkap *</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Syafi'i, S.Pd.I"
                               class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="username" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Username *</label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}" required placeholder="contoh: operator3"
                                   class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white font-mono focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @error('username')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Email Sekolah *</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="petugas@smkn3palu.sch.id"
                                   class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Peran (Role) *</label>
                        <select id="role" name="role" required class="w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            @foreach(\App\Models\User::ROLES as $roleKey => $roleLabel)
                                <option value="{{ $roleKey }}" @selected(old('role', 'operator') === $roleKey)>{{ $roleLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                        <h2 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Kredensial &amp; Status Akun</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Kata Sandi *</label>
                                <input id="password" type="password" name="password" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                                @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">Konfirmasi Kata Sandi *</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required
                                       class="block w-full border border-slate-200 dark:border-slate-700 rounded-xl py-2.5 px-3.5 text-sm bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                            </div>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
                        <input type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Aktifkan akun segera setelah dibuat</span>
                    </label>

                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <a href="{{ route('users.index') }}" class="px-4 py-2.5 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">Batal</a>
                        <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white rounded-xl text-xs font-semibold shadow-sm transition">Simpan Akun</button>
                    </div>
                </form>
            </div>

            {{-- Role Matrix Guide --}}
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#0B1120] text-white rounded-2xl p-6 border border-slate-800 shadow-sm space-y-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#E5A93B]">Matriks Hak Akses</span>
                        <h3 class="text-base font-bold mt-1">Panduan Pemilihan Peran</h3>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-amber-300">Admin (Wakasek / Pengurus Barang)</span>
                                <span class="font-mono text-[10px] text-slate-400">FULL</span>
                            </div>
                            <p class="text-slate-300 mt-1.5 leading-relaxed">Akses penuh operasional gudang plus manajemen akun, data master, pengaturan sekolah, galeri admin, log audit, dan backup ZIP.</p>
                        </div>

                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-emerald-300">Operator (Staf Gudang / Sarpras)</span>
                                <span class="font-mono text-[10px] text-slate-400">OPERASIONAL</span>
                            </div>
                            <p class="text-slate-300 mt-1.5 leading-relaxed">Mencatat pengadaan, ATK/bahan keluar, mutasi BAST, peminjaman alat, stock opname, saldo awal, cetak KIR F4, dan laporan semester.</p>
                        </div>

                        <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sky-300">Viewer (Kepala Sekolah / Pemantau)</span>
                                <span class="font-mono text-[10px] text-slate-400">READ-ONLY</span>
                            </div>
                            <p class="text-slate-300 mt-1.5 leading-relaxed">Memantau dashboard, daftar aset, riwayat mutasi/pinjaman, serta mengunduh KIR F4 dan laporan PDF/Excel tanpa mengubah data.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
