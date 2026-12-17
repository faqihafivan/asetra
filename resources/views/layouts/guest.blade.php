<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ASETRA') }} — Portal Sarpras SMKN 3 Palu</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --asetra-bg: #060B16;
                --asetra-panel: #0B1120;
                --asetra-surface-glass: rgba(15, 23, 42, 0.72);
                --asetra-ink: #F8FAFC;
                --asetra-muted: #94A3B8;
                --asetra-sky: #38BDF8;
                --asetra-blue: #0284C7;
                --asetra-blue-deep: #0369A1;
                --asetra-amber: #E5A93B;
                --asetra-line: rgba(148, 163, 184, 0.16);
                --asetra-danger: #F87171;
                --asetra-font-sans: 'Plus Jakarta Sans', 'Segoe UI Variable', ui-sans-serif, system-ui, -apple-system, sans-serif;
                --asetra-font-serif: 'Cormorant Garamond', 'Iowan Old Style', Georgia, serif;
                --asetra-font-mono: ui-monospace, 'Cascadia Mono', 'SFMono-Regular', Consolas, monospace;
            }

            html, body {
                min-height: 100%;
                margin: 0;
                padding: 0;
                background-color: var(--asetra-bg);
                color: var(--asetra-ink);
                font-family: var(--asetra-font-sans);
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            .font-asetra-sans {
                font-family: var(--asetra-font-sans);
            }

            .font-asetra-serif {
                font-family: var(--asetra-font-serif);
            }

            .font-asetra-mono {
                font-family: var(--asetra-font-mono);
            }

            .asetra-dot-grid {
                background-image: radial-gradient(rgba(148, 163, 184, 0.24) 1px, transparent 1px);
                background-size: 24px 24px;
            }

            /* Keep autofilled credentials seamlessly midnight navy */
            .asetra-input:-webkit-autofill,
            .asetra-input:-webkit-autofill:hover,
            .asetra-input:-webkit-autofill:focus,
            .asetra-input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 1000px #0B1120 inset !important;
                -webkit-text-fill-color: #F8FAFC !important;
                caret-color: #38BDF8;
                transition: background-color 5000s ease-in-out 0s;
            }

            /* Royal Sapphire CTA harmonizing with logo.png */
            .asetra-cta-btn {
                background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 55%, #0369A1 100%);
                color: #FFFFFF;
                box-shadow:
                    0 14px 34px -14px rgba(14, 165, 233, 0.55),
                    inset 0 1px 0 rgba(255, 255, 255, 0.28);
                transition: filter 180ms ease, transform 150ms ease, box-shadow 180ms ease;
            }

            .asetra-cta-btn:hover:not(:disabled) {
                filter: brightness(1.08);
                box-shadow:
                    0 18px 38px -12px rgba(56, 189, 248, 0.62),
                    inset 0 1px 0 rgba(255, 255, 255, 0.36);
            }

            .asetra-cta-btn:active:not(:disabled) {
                transform: translateY(1px);
            }

            .lux-art-pan {
                animation: luxArtPan 28s ease-in-out infinite alternate;
                will-change: transform;
            }

            .lux-fade {
                animation: luxFade 0.65s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            @keyframes luxArtPan {
                0% { transform: scale(1) translate3d(0, 0, 0); }
                100% { transform: scale(1.06) translate3d(-1%, -1%, 0); }
            }

            @keyframes luxFade {
                from {
                    opacity: 0;
                    transform: translateY(10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .lux-art-pan,
                .lux-fade {
                    animation: none !important;
                    transform: none !important;
                }
            }
        </style>
    </head>
    <body class="min-h-dvh bg-[var(--asetra-bg)] text-[var(--asetra-ink)] font-asetra-sans selection:bg-[#38BDF8]/25 selection:text-white">
        @if ($wide)
            <main class="min-h-dvh lg:h-dvh lg:overflow-hidden w-full bg-[var(--asetra-bg)]">
                {{ $slot }}
            </main>
        @else
            <main class="min-h-dvh flex flex-col items-center justify-center px-4 py-8 bg-[var(--asetra-bg)] relative overflow-hidden">
                <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(56,189,248,0.12),transparent_55%)]" aria-hidden="true"></div>
                <div class="lux-fade relative z-10 w-full max-w-[420px]">
                    <div class="p-1 rounded-[22px] border border-sky-400/20 bg-white/[0.03] shadow-[0_30px_80px_rgba(0,0,0,0.75)]">
                        <div class="rounded-[18px] bg-[#FAF8F4] text-[#0F172A] px-6 py-7 sm:px-8 sm:py-8">
                            {{ $slot }}
                        </div>
                    </div>
                    <p class="mt-4 text-center text-[11px] text-[var(--asetra-muted)]">
                        &copy; {{ date('Y') }} ASETRA &middot; SMK Negeri 3 Palu
                    </p>
                </div>
            </main>
        @endif
    </body>
</html>
