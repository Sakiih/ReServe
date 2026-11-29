<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $recentLogs = AuditLog::with('actor:id,name,email')
            ->latest('created_at')
            ->take(10)
            ->get()
            ->map(fn (AuditLog $log) => [
                'id' => $log->id,
                'actor_name' => $log->actor?->name ?? 'Sistem',
                'actor_role' => $log->actor_role,
                'action' => $log->action,
                'summary' => $log->summary,
                'created_at' => $log->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i:s'),
            ]);

        return Inertia::render('SuperAdmin/Dashboard', [
            'recentLogs' => $recentLogs,
            'stats' => [
                'total_users' => User::count(),
                'admin_count' => User::where('role', UserRole::Admin)->count(),
                'verified_merchants' => MerchantProfile::where('is_verified', true)->count(),
                'completed_orders' => Order::where('status', OrderStatus::Completed)->count(),
            ],
        ]);
    }
}
