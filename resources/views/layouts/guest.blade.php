<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'ASETRA') }} — Masuk</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; }
            html, body { height: 100%; overflow: hidden; margin: 0; padding: 0; }

            .bg-executive {
                background: radial-gradient(circle at 20% 20%, #0f2942 0%, #090e1a 52%, #050811 100%);
            }

            .arch-grid {
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(to right, rgba(148, 163, 184, 0.06) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(148, 163, 184, 0.06) 1px, transparent 1px);
                background-size: 44px 44px;
            }

            .ambient-glow {
                position: absolute;
                width: 520px;
                height: 520px;
                border-radius: 9999px;
                background: radial-gradient(circle, rgba(14, 165, 233, 0.16) 0%, transparent 70%);
                top: -160px;
                right: -120px;
                pointer-events: none;
            }

            .ambient-glow-2 {
                position: absolute;
                width: 440px;
                height: 440px;
                border-radius: 9999px;
                background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
                bottom: -140px;
                left: -100px;
                pointer-events: none;
            }

            .login-card {
                background: rgba(255, 255, 255, 0.98);
                border: 1px solid rgba(255, 255, 255, 0.18);
                box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
            }

            .card-enter {
                animation: cardEnter 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            @keyframes cardEnter {
                from { opacity: 0; transform: translateY(20px) scale(0.98); }
                to   { opacity: 1; transform: translateY(0) scale(1); }
            }
        </style>
    </head>
    <body class="h-full overflow-hidden">
        <div class="bg-executive fixed inset-0">
            <div class="arch-grid"></div>
            <div class="ambient-glow"></div>
            <div class="ambient-glow-2"></div>

            <div class="fixed bottom-0 left-0 right-0 pointer-events-none opacity-40">
                <svg viewBox="0 0 1440 160" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" class="w-full h-32">
                    <path fill="rgba(56,189,248,0.08)" d="M0,96 C320,150 640,30 960,96 C1180,140 1320,70 1440,96 L1440,160 L0,160 Z"/>
                    <path fill="rgba(255,255,255,0.04)" d="M0,120 C260,70 580,150 900,115 C1150,88 1300,130 1440,110 L1440,160 L0,160 Z"/>
                </svg>
            </div>
        </div>

        <div class="fixed inset-0 flex items-center justify-center px-4">
            <div class="login-card card-enter w-full max-w-sm rounded-2xl overflow-hidden">
                <div class="h-1 bg-gradient-to-r from-slate-900 via-sky-600 to-emerald-500"></div>
                <div class="px-7 py-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <div class="fixed bottom-4 left-0 right-0 text-center pointer-events-none">
            <p class="text-slate-400/70 text-xs tracking-wide">&copy; {{ date('Y') }} ASETRA v2.1 &middot; SMK Negeri 3 Palu</p>
        </div>
    </body>
</html>
