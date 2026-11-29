<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingController extends Controller
{
    public function index(): Response
    {
        $settings = SystemSetting::with('updater:id,name')
            ->orderBy('group')
            ->orderBy('key')
            ->get()
            ->map(fn (SystemSetting $s) => [
                'id' => $s->id,
                'key' => $s->key,
                'label' => $s->label,
                'value' => $s->value,
                'group' => $s->group,
                'updated_by' => $s->updater?->name,
                'updated_at' => $s->updated_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            ]);

        return Inertia::render('SuperAdmin/Settings', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request, AuditLogger $auditLogger): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.key' => ['required', 'string', 'exists:system_settings,key'],
            'settings.*.value' => ['nullable', 'string', 'max:500'],
        ]);

        foreach ($validated['settings'] as $item) {
            SystemSetting::where('key', $item['key'])->update([
                'value' => $item['value'] ?? '',
                'updated_by' => $request->user()->id,
            ]);
        }

        $auditLogger->log(
            $request->user(),
            'system_settings_updated',
            'Memperbarui konfigurasi utama sistem ReServe.',
            null,
            ['keys' => array_column($validated['settings'], 'key')],
            $request->ip()
        );

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
