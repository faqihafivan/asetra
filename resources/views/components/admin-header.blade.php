@props([
    'eyebrow' => 'Manajemen Admin',
    'title',
    'subtitle' => null,
])

<div class="relative overflow-hidden rounded-2xl bg-[#0B1120] border border-slate-800 px-5 py-5 sm:px-6 sm:py-6 shadow-sm">
    <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
         style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 22px 22px;"></div>
    <div class="absolute -top-16 -right-16 w-60 h-60 rounded-full bg-sky-500/15 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="min-w-0">
            <div class="flex items-center gap-2 mb-1.5">
                <span class="h-1.5 w-5 rounded-full bg-[#E5A93B] shrink-0"></span>
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#E5A93B] truncate">
                    {{ $eyebrow }}
                </p>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white leading-tight">
                {{ $title }}
            </h1>
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if (isset($actions) && $actions->isNotEmpty())
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
