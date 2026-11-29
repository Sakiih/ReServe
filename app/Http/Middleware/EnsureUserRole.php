<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Pastikan pengguna terautentikasi, aktif, dan memiliki salah satu role yang diizinkan.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Admin atau Super Admin.');
        }

        if ($roles !== []) {
            $allowed = array_map(fn (string $role) => UserRole::from($role), $roles);
            if (! $user->hasRole(...$allowed)) {
                abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
            }
        }

        return $next($request);
    }
}
