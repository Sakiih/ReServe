<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $role = trim((string) $request->query('role', 'all'));
        $search = trim((string) $request->query('q', ''));

        $query = AuditLog::with('actor:id,name,email')
            ->latest('created_at');

        if ($role !== 'all' && $role !== '') {
            $query->where('actor_role', $role);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(fn ($q) => $q->where('action', 'like', $like)->orWhere('summary', 'like', $like));
        }

        $logs = $query->take(100)->get()->map(fn (AuditLog $log) => [
            'id' => $log->id,
            'actor_name' => $log->actor?->name ?? 'Sistem',
            'actor_email' => $log->actor?->email ?? '-',
            'actor_role' => $log->actor_role,
            'action' => $log->action,
            'summary' => $log->summary,
            'ip_address' => $log->ip_address,
            'created_at' => $log->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i:s'),
        ]);

        return Inertia::render('SuperAdmin/AuditLogs', [
            'logs' => $logs,
            'filters' => [
                'role' => $role,
                'q' => $search,
            ],
        ]);
    }
}
