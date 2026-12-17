<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AssetUnit;
use App\Models\Item;
use App\Models\Location;
use App\Models\SchoolSetting;
use App\Services\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AuthenticatedSessionController extends Controller
{
    public function __construct(
        private ActivityLogService $activityLog
    ) {}

    /**
     * Display the login view with safe plain school metadata and inventory counts.
     */
    public function create(): View
    {
        $schoolInfo = [
            'school_name' => 'SMK Negeri 3 Palu',
            'active_semester' => 'Ganjil 2026/2027',
            'city' => 'Palu',
        ];
        $systemStats = [
            'locations' => 0,
            'items' => 0,
            'asset_units' => 0,
        ];

        try {
            $setting = SchoolSetting::first(['school_name', 'active_semester', 'city']);
            if ($setting) {
                $schoolInfo = [
                    'school_name' => $setting->school_name ?: $schoolInfo['school_name'],
                    'active_semester' => $setting->active_semester ?: $schoolInfo['active_semester'],
                    'city' => $setting->city ?: $schoolInfo['city'],
                ];
            }
            $systemStats = [
                'locations' => Location::count(),
                'items' => Item::count(),
                'asset_units' => AssetUnit::count(),
            ];
        } catch (Throwable) {
            // Keep safe defaults if tables are unavailable during early setup.
        }

        return view('auth.login', [
            'schoolInfo' => $schoolInfo,
            'systemStats' => $systemStats,
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse|JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();
        if ($user) {
            $this->activityLog->log(
                'auth.login',
                "Masuk ke sistem sebagai {$user->role}",
                $user,
                $user->id,
                [
                    'ip' => $request->ip(),
                    'user_agent' => Str::limit((string) $request->userAgent(), 180),
                ]
            );
            $request->session()->flash('success', "Selamat datang kembali, {$user->name}.");
        }

        $intended = redirect()->intended(route('dashboard', absolute: false));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berhasil masuk.',
                'redirect' => $intended->getTargetUrl(),
                'user' => $user ? [
                    'name' => $user->name,
                    'role' => $user->role,
                ] : null,
            ]);
        }

        return $intended;
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $this->activityLog->log(
                'auth.logout',
                'Keluar dari sistem',
                $user,
                $user->id,
                ['ip' => $request->ip()]
            );
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
