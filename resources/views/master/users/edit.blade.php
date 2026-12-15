<x-app-layout>
    @section('page_title', 'Ubah Akun Petugas')

    <div class="max-w-xl mx-auto space-y-6">
        <div>
            <p class="text-xs text-gray-500 dark:text-gray-400">Administrasi / Akun Pengguna / Ubah</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Ubah Akun Petugas</h1>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-200 dark:border-gray-700">
            <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Username *</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        @error('username')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Peran (Role) *</label>
                        <select name="role" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                            <option value="operator" @selected(old('role', $user->role) === 'operator')>Operator (Staf Gudang / Sarpras)</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Wakasek / Pengurus Barang)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Reset Password (Opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                        @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-200">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-lg py-2 px-3 text-sm bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-700 dark:text-gray-300">Akun Aktif</span>
                </label>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-xs font-semibold uppercase text-gray-700">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold uppercase hover:bg-blue-700">Perbarui Akun</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
