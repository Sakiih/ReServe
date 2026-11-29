<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /**
     * Catat aktivitas sensitif Admin, Super Admin, atau sistem ke audit_logs.
     *
     * @param  array<string, mixed>|null  $metadata
     */
    public function log(
        ?User $actor,
        string $action,
        string $summary,
        ?Model $target = null,
        ?array $metadata = null,
        ?string $ipAddress = null,
    ): AuditLog {
        return AuditLog::create([
            'actor_id' => $actor?->id,
            'actor_role' => $actor?->role?->value ?? 'system',
            'action' => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target?->getKey(),
            'summary' => $summary,
            'metadata' => $metadata,
            'ip_address' => $ipAddress ?? request()?->ip(),
            'created_at' => now('Asia/Pontianak'),
        ]);
    }
}
