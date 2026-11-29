<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(Request $request): Response
    {
        $roleFilter = (string) $request->query('role', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = User::with('merchantProfile:id,user_id,business_name,active_sales_model')
            ->whereIn('role', [UserRole::Customer, UserRole::Merchant])
            ->latest();

        if (in_array($roleFilter, [UserRole::Customer->value, UserRole::Merchant->value], true)) {
            $query->where('role', $roleFilter);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like));
        }

        $users = $query->get()->map(fn (User $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'email' => $u->email,
            'phone' => $u->phone,
            'role' => $u->role->value,
            'role_label' => $u->role->label(),
            'is_active' => $u->is_active,
            'merchant_business' => $u->merchantProfile?->business_name,
            'merchant_model' => $u->merchantProfile?->active_sales_model?->label(),
            'created_at' => $u->created_at?->timezone('Asia/Pontianak')->format('d M Y'),
        ]);

        return Inertia::render('Admin/Users', [
            'users' => $users,
            'filters' => [
                'role' => $roleFilter,
                'q' => $search,
            ],
        ]);
    }

    public function toggleStatus(Request $request, User $user, AuditLogger $auditLogger): RedirectResponse
    {
        if (! $user->hasRole(UserRole::Customer, UserRole::Merchant)) {
            abort(403, 'Admin tidak berwenang mengubah status akun internal.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $auditLogger->log(
            $request->user(),
            'user_status_toggled',
            ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan')." akun {$user->role->label()} ({$user->email}).",
            $user,
            ['is_active' => $user->is_active],
            $request->ip()
        );

        return back()->with('success', "Status akun {$user->name} diperbarui.");
    }
}
