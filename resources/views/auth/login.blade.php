<x-guest-layout>
    <div x-data="{
        email: '{{ old('email') }}',
        password: '',
        showPass: false
    }">

        <div class="flex items-center gap-3 mb-5">
            <div class="p-2 bg-slate-900 rounded-xl shadow-sm shrink-0">
                <img src="{{ asset('logo.png') }}" class="h-7 w-7 object-contain" alt="ASETRA">
            </div>
            <div>
                <h1 class="text-base font-extrabold text-slate-900 tracking-wide leading-tight">ASETRA v2.1</h1>
                <p class="text-xs font-medium text-slate-500 leading-tight">SMK Negeri 3 Palu</p>
            </div>
        </div>

        <div class="mb-5">
            <h2 class="text-xl font-extrabold tracking-tight text-slate-900">Masuk ke Sistem</h2>
            <p class="text-xs text-slate-500 mt-0.5">Gunakan email atau username petugas sarpras</p>
        </div>

        <x-auth-session-status class="mb-3 text-xs" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[11px] font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Email / Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <input id="email" type="text" name="email" x-model="email"
                           required autofocus autocomplete="username"
                           placeholder="admin@smkn3palu.sch.id"
                           class="block w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('email') border-rose-400 bg-rose-50 @enderror">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-sky-600 hover:underline font-semibold">Lupa?</a>
                    @endif
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 pointer-events-none">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </span>
                    <input id="password" :type="showPass ? 'text' : 'password'" name="password"
                           x-model="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="block w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all @error('password') border-rose-400 bg-rose-50 @enderror">
                    <button type="button" @click="showPass = !showPass" aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg x-show="!showPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
            </div>

            <div class="flex items-center justify-between pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-slate-900 focus:ring-sky-500">
                    <span class="text-xs text-slate-500">Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm rounded-xl shadow-md transition-all duration-150 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Masuk ke Sistem
            </button>
        </form>

        <div class="mt-4 pt-4 border-t border-slate-100">
            <p class="text-center text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2.5">Akses Cepat Demo</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button"
                        @click="email = 'admin@smkn3palu.sch.id'; password = 'password'"
                        class="flex items-center gap-2 px-2.5 py-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-xl transition">
                    <div class="w-6 h-6 rounded-lg bg-slate-900 flex items-center justify-center text-white text-[11px] font-bold shrink-0">A</div>
                    <div class="text-left min-w-0">
                        <p class="text-xs font-bold text-slate-800 leading-none">Admin</p>
                        <p class="text-[10px] text-slate-400 truncate leading-none mt-0.5">admin@smkn3palu...</p>
                    </div>
                </button>
                <button type="button"
                        @click="email = 'operator1@smkn3palu.sch.id'; password = 'password'"
                        class="flex items-center gap-2 px-2.5 py-2 bg-emerald-50/70 hover:bg-emerald-100/70 border border-emerald-200/80 rounded-xl transition">
                    <div class="w-6 h-6 rounded-lg bg-emerald-600 flex items-center justify-center text-white text-[11px] font-bold shrink-0">O</div>
                    <div class="text-left min-w-0">
                        <p class="text-xs font-bold text-emerald-800 leading-none">Operator 1</p>
                        <p class="text-[10px] text-emerald-600 truncate leading-none mt-0.5">operator1@smkn3...</p>
                    </div>
                </button>
            </div>
        </div>
    </div>
</x-guest-layout>
