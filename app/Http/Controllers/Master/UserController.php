<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
            'operators' => User::where('role', 'operator')->count(),
            'viewers' => User::where('role', 'viewer')->count(),
        ];

        return view('master.users.index', compact('users', 'stats'));
    }

    public function create(): View
    {
        return view('master.users.create');
    }

    public function store(Request $request, ActivityLogService $logService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|alpha_dash|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,operator,viewer',
            'password' => 'required|string|min:6|confirmed',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        $logService->log('user.create', "Menambahkan akun petugas {$user->name} ({$user->role})", $user);

        return redirect()->route('users.index')
            ->with('success', "Akun petugas {$user->name} berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        return view('master.users.edit', compact('user'));
    }

    public function update(Request $request, User $user, ActivityLogService $logService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:100', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => 'required|in:admin,operator,viewer',
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'nullable|boolean',
        ]);

        $isActive = $request->boolean('is_active', false);
        if ($user->id === Auth::id() && !$isActive) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $payload = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);
        $logService->log('user.update', "Memperbarui akun petugas {$user->name}", $user);

        return redirect()->route('users.index')
            ->with('success', "Akun petugas {$user->name} berhasil diperbarui.");
    }

    public function toggleActive(User $user, ActivityLogService $logService): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $logService->log('user.toggle_active', "Akun {$user->name} {$statusText}", $user);

        return redirect()->route('users.index')
            ->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    public function destroy(User $user, ActivityLogService $logService): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->update(['is_active' => false]);
        $user->delete();
        $logService->log('user.delete', "Menonaktifkan & menghapus akun {$user->name}", $user);

        return redirect()->route('users.index')
            ->with('success', 'Akun petugas berhasil dihapus (riwayat transaksi tetap terjaga).');
    }
}
