<x-guest-layout :wide="true">
    <div x-data="{
            email: @js(old('email', '')),
            password: '',
            showPass: false,
            capsLock: false,
            submitting: false,
            activePreset: '',
            applyPreset(preset, presetEmail) {
                this.activePreset = preset;
                this.email = presetEmail;
                this.password = 'password';
                this.$nextTick(() => this.$refs.submitBtn?.focus());
            },
            checkCaps(event) {
                if (typeof event.getModifierState === 'function') {
                    this.capsLock = event.getModifierState('CapsLock');
                }
            }
        }"
        class="min-h-dvh lg:h-dvh w-full grid lg:grid-cols-12 bg-[var(--asetra-bg)]">

        {{-- Left Editorial Architectural Vault (7 cols) --}}
        <section class="hidden lg:flex lg:col-span-7 relative overflow-hidden flex-col justify-between p-10 xl:p-14 select-none">
            {{-- Bespoke Midnight-Navy, Sapphire & Amber Smart Archive Artwork --}}
            <img src="{{ asset('images/login-asetra-art.jpg') }}"
                 alt=""
                 aria-hidden="true"
                 class="lux-art-pan absolute inset-0 h-full w-full object-cover object-center">

            {{-- Blueprint Dot-Grid matching dashboard command banner --}}
            <div class="asetra-dot-grid absolute inset-0 opacity-30 pointer-events-none" aria-hidden="true"></div>

            {{-- Layered Midnight-Navy Shadow Scrims & Right-Edge Merge into #0B1120 --}}
            <div class="absolute inset-0 bg-gradient-to-t from-[#060B16] via-[#060B16]/45 to-[#060B16]/80" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#060B16]/40 via-transparent to-[#0B1120]" aria-hidden="true"></div>

            {{-- Top Brand Lockup --}}
            <header class="relative z-10 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="h-10 w-10 rounded-xl bg-white/95 p-1.5 shadow-sm ring-1 ring-white/25 flex items-center justify-center shrink-0">
                        <img src="{{ asset('logo.png') }}" alt="Logo ASETRA" class="h-full w-full object-contain">
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-extrabold tracking-[0.26em] text-white">ASETRA</span>
                        <span class="h-3.5 w-px bg-[#38BDF8]/40" aria-hidden="true"></span>
                        <span class="text-xs font-medium tracking-wide text-slate-200">{{ $schoolInfo['school_name'] ?? 'SMK Negeri 3 Palu' }}</span>
                    </div>
                </div>

                <span class="font-asetra-mono text-[10px] tracking-[0.2em] text-[#38BDF8] uppercase">
                    Intranet Sarpras &middot; v2.2
                </span>
            </header>

            {{-- Bottom Editorial Domain Statement & Telemetry Ledger --}}
            <div class="relative z-10 max-w-2xl">
                <div class="w-12 h-0.5 bg-[#E5A93B] mb-5" aria-hidden="true"></div>
                <h1 class="text-[38px] xl:text-[46px] font-bold leading-[1.08] tracking-[-0.02em] text-[#F8FAFC]">
                    Kendali Aset &amp;<br>
                    <span class="text-[#38BDF8] font-light">Inventaris Sekolah.</span>
                </h1>
                <p class="mt-3.5 max-w-lg text-[13px] xl:text-sm font-normal leading-relaxed text-slate-300">
                    Kelola pengadaan barang, mutasi antar bengkel, peminjaman alat praktik, hingga pencetakan Kartu Inventaris Ruang F4 dalam satu ruang kendali intranet.
                </p>

                {{-- Frosted Midnight-Navy Telemetry Ledger --}}
                <div class="mt-6 grid grid-cols-3 gap-3 rounded-xl border border-white/10 bg-[#0B1120]/75 backdrop-blur-md p-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-wider text-slate-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#E5A93B] shrink-0"></span>
                            <span class="truncate">Ruangan &amp; Bengkel</span>
                        </div>
                        <p class="font-asetra-mono text-base xl:text-lg font-semibold text-white mt-1 tabular-nums">
                            {{ number_format($systemStats['locations'] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="min-w-0 border-l border-white/10 pl-3">
                        <div class="flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-wider text-slate-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#38BDF8] shrink-0"></span>
                            <span class="truncate">Katalog / Unit Aset</span>
                        </div>
                        <p class="font-asetra-mono text-base xl:text-lg font-semibold text-white mt-1 tabular-nums">
                            {{ number_format($systemStats['items'] ?? 0, 0, ',', '.') }} <span class="text-slate-400 font-normal">/</span> {{ number_format($systemStats['asset_units'] ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="min-w-0 border-l border-white/10 pl-3">
                        <div class="flex items-center gap-1.5 text-[10px] font-medium uppercase tracking-wider text-slate-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                            <span class="truncate">Semester Aktif</span>
                        </div>
                        <p class="font-asetra-mono text-xs xl:text-sm font-semibold text-[#38BDF8] mt-1.5 truncate">
                            {{ $schoolInfo['active_semester'] ?? 'Ganjil 2026/2027' }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Right Midnight-Navy Form Sanctuary (5 cols) --}}
        <section class="lg:col-span-5 relative flex flex-col justify-between bg-[var(--asetra-panel)] px-7 py-7 sm:px-12 lg:px-12 xl:px-16 overflow-y-auto lg:overflow-hidden">
            {{-- Vertical sapphire hairline border --}}
            <div class="hidden lg:block absolute inset-y-0 left-0 w-px bg-gradient-to-b from-transparent via-[#38BDF8]/30 to-transparent" aria-hidden="true"></div>

            {{-- Subtle sapphire aura top-right --}}
            <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-[radial-gradient(circle,rgba(56,189,248,0.08)_0%,transparent_70%)]" aria-hidden="true"></div>

            {{-- Top Sanctuary Bar --}}
            <div class="relative z-10 flex items-center justify-between gap-3">
                {{-- Mobile brand lockup --}}
                <div class="flex lg:hidden items-center gap-2.5 min-w-0">
                    <div class="h-9 w-9 rounded-xl bg-white/95 p-1.5 shadow-sm ring-1 ring-white/20 flex items-center justify-center shrink-0">
                        <img src="{{ asset('logo.png') }}" alt="Logo ASETRA" class="h-full w-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <p class="text-[11px] font-extrabold tracking-[0.22em] text-white">ASETRA</p>
                        <p class="text-[11px] text-[var(--asetra-muted)] truncate">{{ $schoolInfo['school_name'] ?? 'SMK Negeri 3 Palu' }}</p>
                    </div>
                </div>

                <div class="hidden lg:block font-asetra-mono text-[10px] tracking-[0.18em] text-slate-400">
                    PORTAL SARANA &amp; PRASARANA
                </div>

                <div class="inline-flex items-center gap-2 text-[10px] tracking-wider text-slate-300 shrink-0">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-60"></span>
                        <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-400"></span>
                    </span>
                    <span class="font-asetra-mono uppercase">Intranet Aktif</span>
                </div>
            </div>

            {{-- Center Form Column --}}
            <div class="lux-fade relative z-10 my-auto w-full max-w-[365px] mx-auto py-5">
                <p class="font-asetra-mono text-[10px] font-semibold tracking-[0.22em] text-[#E5A93B] uppercase">
                    {{ mb_strtoupper(($schoolInfo['school_name'] ?? 'SMK NEGERI 3 PALU') . ' · ' . ($schoolInfo['city'] ?? 'PALU')) }}
                </p>
                <h2 class="text-[32px] sm:text-[34px] font-bold leading-tight tracking-tight text-[#F8FAFC] mt-2">
                    Masuk ke ASETRA
                </h2>
                <p class="text-[13px] font-normal text-[var(--asetra-muted)] mt-1.5">
                    Gunakan akun petugas gudang, admin sarpras, atau pimpinan sekolah.
                </p>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mt-5 rounded-lg border border-emerald-400/25 bg-emerald-950/50 px-3.5 py-2.5 text-xs text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Validation Error Alert --}}
                @if ($errors->any())
                    <div role="alert" class="mt-5 flex items-start gap-2.5 rounded-lg border border-[#F87171]/35 bg-[#2A1114]/90 px-3.5 py-2.5 text-xs text-[#FECACA]">
                        <svg class="h-4 w-4 shrink-0 mt-0.5 text-[#F87171]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <div class="space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <p class="leading-snug">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" @submit="submitting = true" class="mt-7 space-y-6">
                    @csrf

                    {{-- Email / Username Hairline Input --}}
                    <div class="group relative">
                        <label for="email" class="block text-[10px] font-semibold tracking-[0.2em] uppercase text-slate-400 mb-1.5">
                            Email atau Username
                        </label>
                        <div class="relative">
                            <input id="email"
                                   type="text"
                                   name="email"
                                   x-model="email"
                                   @input="activePreset = ''"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="admin@smkn3palu.sch.id"
                                   class="asetra-input peer w-full bg-transparent border-0 border-b border-slate-700/80 px-0 py-2.5 text-sm text-[#F8FAFC] placeholder-slate-600 focus:outline-none focus:ring-0">
                            <span class="pointer-events-none absolute bottom-0 left-0 h-px w-full origin-center scale-x-0 bg-[#38BDF8] transition-transform duration-300 peer-focus:scale-x-100" aria-hidden="true"></span>
                        </div>
                    </div>

                    {{-- Password Hairline Input --}}
                    <div class="group relative">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="password" class="block text-[10px] font-semibold tracking-[0.2em] uppercase text-slate-400">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-[11px] font-medium text-[#38BDF8] hover:text-sky-300 transition-colors">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <input id="password"
                                   :type="showPass ? 'text' : 'password'"
                                   name="password"
                                   x-model="password"
                                   @input="activePreset = ''"
                                   @keydown="checkCaps($event)"
                                   @keyup="checkCaps($event)"
                                   @blur="capsLock = false"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="asetra-input peer w-full bg-transparent border-0 border-b border-slate-700/80 pl-0 pr-9 py-2.5 text-sm text-[#F8FAFC] placeholder-slate-600 focus:outline-none focus:ring-0">
                            <span class="pointer-events-none absolute bottom-0 left-0 h-px w-full origin-center scale-x-0 bg-[#38BDF8] transition-transform duration-300 peer-focus:scale-x-100" aria-hidden="true"></span>

                            <button type="button"
                                    @click="showPass = !showPass"
                                    :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute inset-y-0 right-0 flex items-center pl-2 text-slate-400 hover:text-[#38BDF8] transition-colors focus:outline-none">
                                <svg x-show="!showPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <p x-show="capsLock" x-cloak class="mt-2 inline-flex items-center gap-1.5 text-[11px] text-[#E5A93B]">
                            <span class="h-1 w-1 rounded-full bg-[#E5A93B]"></span>
                            Caps Lock aktif
                        </p>
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox"
                                   name="remember"
                                   class="h-3.5 w-3.5 rounded-sm border-slate-600 bg-transparent text-[#0284C7] focus:ring-[#38BDF8]/40 focus:ring-offset-0">
                            <span class="text-xs font-normal text-[var(--asetra-muted)]">Pertahankan sesi masuk</span>
                        </label>
                    </div>

                    {{-- Royal Sapphire Primary CTA --}}
                    <button type="submit"
                            x-ref="submitBtn"
                            :disabled="submitting"
                            class="asetra-cta-btn w-full inline-flex items-center justify-center gap-2.5 rounded-lg px-5 py-3.5 text-[11px] font-bold tracking-[0.2em] uppercase focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:ring-offset-2 focus:ring-offset-[#0B1120] disabled:opacity-75 disabled:cursor-not-allowed">
                        <svg x-show="submitting" x-cloak class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span x-text="submitting ? 'MEMVERIFIKASI...' : 'MASUK KE SISTEM'">MASUK KE SISTEM</span>
                        <svg x-show="!submitting" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </button>
                </form>

                {{-- Whisper-Quiet Local Demo Switcher --}}
                @if (app()->environment(['local', 'testing']))
                    <div class="mt-6 pt-5 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-400">Uji lokal:</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button"
                                    @click="applyPreset('admin', 'admin@smkn3palu.sch.id')"
                                    :class="activePreset === 'admin' ? 'border-[#38BDF8] text-[#38BDF8] bg-[#38BDF8]/10' : 'border-slate-700/80 text-slate-300 hover:border-[#38BDF8]/50 hover:text-white'"
                                    class="rounded-md border px-2.5 py-1 text-[11px] transition-colors">
                                Admin
                            </button>
                            <button type="button"
                                    @click="applyPreset('operator', 'operator1@smkn3palu.sch.id')"
                                    :class="activePreset === 'operator' ? 'border-[#38BDF8] text-[#38BDF8] bg-[#38BDF8]/10' : 'border-slate-700/80 text-slate-300 hover:border-[#38BDF8]/50 hover:text-white'"
                                    class="rounded-md border px-2.5 py-1 text-[11px] transition-colors">
                                Operator
                            </button>
                            <button type="button"
                                    @click="applyPreset('viewer', 'kepsek@smkn3palu.sch.id')"
                                    :class="activePreset === 'viewer' ? 'border-[#38BDF8] text-[#38BDF8] bg-[#38BDF8]/10' : 'border-slate-700/80 text-slate-300 hover:border-[#38BDF8]/50 hover:text-white'"
                                    class="rounded-md border px-2.5 py-1 text-[11px] transition-colors">
                                Kepsek
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Quiet Sanctuary Footer --}}
            <footer class="relative z-10 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                <span>&copy; {{ date('Y') }} ASETRA &middot; SMK Negeri 3 Palu &middot; Sistem Inventaris &amp; KIR</span>
                <span class="lg:hidden font-asetra-mono text-[10px] text-slate-400 shrink-0">{{ $schoolInfo['active_semester'] ?? 'Ganjil 2026/2027' }}</span>
            </footer>
        </section>
    </div>
</x-guest-layout>
