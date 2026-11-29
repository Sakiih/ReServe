<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class AdminUserController extends Controller
{
    public function index(): Response
    {
        $admins = User::where('role', UserRole::Admin)
            ->latest()
            ->get()
            ->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'phone' => $u->phone,
                'is_active' => $u->is_active,
                'created_at' => $u->created_at?->timezone('Asia/Pontianak')->format('d M Y'),
            ]);

        return Inertia::render('SuperAdmin/AdminUsers', [
            'admins' => $admins,
        ]);
    }

    public function store(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', Password::min(8)],
        ], [
            'name.required' => 'Nama Admin wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);

        $auditLogger->log(
            $request->user(),
            'admin_account_created',
            "Membuat akun Admin baru ({$admin->email}).",
            $admin,
            null,
            $request->ip()
        );

        return back()->with('success', "Akun Admin {$admin->name} berhasil dibuat.");
    }

    public function update(Request $request, User $adminUser, AuditLogger $auditLogger): RedirectResponse
    {
        if ($adminUser->role !== UserRole::Admin) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($adminUser->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', Password::min(8)],
        ]);

        $adminUser->name = $validated['name'];
        $adminUser->email = $validated['email'];
        $adminUser->phone = $validated['phone'] ?? null;
        if (! empty($validated['password'])) {
            $adminUser->password = $validated['password'];
        }
        $adminUser->save();

        $auditLogger->log(
            $request->user(),
            'admin_account_updated',
            "Memperbarui akun Admin ({$adminUser->email}).",
            $adminUser,
            null,
            $request->ip()
        );

        return back()->with('success', "Data Admin {$adminUser->name} diperbarui.");
    }

    public function toggleStatus(Request $request, User $adminUser, AuditLogger $auditLogger): RedirectResponse
    {
        if ($adminUser->role !== UserRole::Admin || $adminUser->id === $request->user()->id) {
            abort(403);
        }

        $adminUser->update(['is_active' => ! $adminUser->is_active]);

        $auditLogger->log(
            $request->user(),
            'admin_account_toggled',
            ($adminUser->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." akun Admin ({$adminUser->email}).",
            $adminUser,
            ['is_active' => $adminUser->is_active],
            $request->ip()
        );

        return back()->with('success', "Status akun Admin {$adminUser->name} diperbarui.");
    }
}
