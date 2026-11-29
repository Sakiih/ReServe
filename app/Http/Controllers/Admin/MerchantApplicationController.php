<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MerchantApplicationStatus;
use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\MerchantApplication;
use App\Models\MerchantProfile;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class MerchantApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        $statusFilter = (string) $request->query('status', 'all');

        $query = MerchantApplication::with(['user:id,name,email,role', 'reviewer:id,name'])
            ->latest();

        if ($statusFilter !== 'all' && MerchantApplicationStatus::tryFrom($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $applications = $query->get()->map(fn (MerchantApplication $app) => [
            'id' => $app->id,
            'business_name' => $app->business_name,
            'business_category' => $app->business_category,
            'owner_name' => $app->owner_name,
            'phone' => $app->phone,
            'address' => $app->address,
            'district' => $app->district,
            'operational_hours' => $app->operational_hours,
            'supporting_notes' => $app->supporting_notes,
            'has_document' => (bool) $app->supporting_document_path,
            'status' => $app->status->value,
            'status_label' => $app->status->label(),
            'survey_scheduled_at' => $app->survey_scheduled_at?->timezone('Asia/Pontianak')->format('Y-m-d\TH:i'),
            'survey_scheduled_display' => $app->survey_scheduled_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            'survey_notes' => $app->survey_notes,
            'review_notes' => $app->review_notes,
            'applicant_email' => $app->user?->email,
            'reviewer_name' => $app->reviewer?->name,
            'reviewed_at' => $app->reviewed_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            'created_at' => $app->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
        ]);

        return Inertia::render('Admin/Applications', [
            'applications' => $applications,
            'statusFilter' => $statusFilter,
            'statusOptions' => array_map(fn (MerchantApplicationStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ], MerchantApplicationStatus::cases()),
        ]);
    }

    public function review(
        Request $request,
        MerchantApplication $application,
        AuditLogger $auditLogger
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                MerchantApplicationStatus::InSurvey->value,
                MerchantApplicationStatus::NeedsRevision->value,
                MerchantApplicationStatus::Approved->value,
                MerchantApplicationStatus::Rejected->value,
            ])],
            'survey_scheduled_at' => ['nullable', 'date'],
            'survey_notes' => ['nullable', 'string', 'max:1000'],
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status keputusan wajib dipilih.',
        ]);

        $newStatus = MerchantApplicationStatus::from($validated['status']);

        if (in_array($newStatus, [MerchantApplicationStatus::NeedsRevision, MerchantApplicationStatus::Rejected], true)
            && empty(trim((string) ($validated['review_notes'] ?? '')))) {
            return back()->withErrors([
                'review_notes' => 'Catatan pemeriksaan wajib diisi saat meminta perbaikan atau menolak pengajuan.',
            ]);
        }

        $oldStatus = $application->status->value;

        DB::transaction(function () use ($application, $newStatus, $validated, $request): void {
            $application->update([
                'status' => $newStatus,
                'survey_scheduled_at' => $validated['survey_scheduled_at'] ?? $application->survey_scheduled_at,
                'survey_notes' => $validated['survey_notes'] ?? $application->survey_notes,
                'review_notes' => $validated['review_notes'] ?? $application->review_notes,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now('Asia/Pontianak'),
            ]);

            if ($newStatus === MerchantApplicationStatus::Approved) {
                MerchantProfile::updateOrCreate(
                    ['user_id' => $application->user_id],
                    [
                        'merchant_application_id' => $application->id,
                        'business_name' => $application->business_name,
                        'business_category' => $application->business_category,
                        'phone' => $application->phone,
                        'address' => $application->address,
                        'district' => $application->district,
                        'operational_hours' => $application->operational_hours,
                        'is_verified' => true,
                        'is_open' => true,
                        'active_sales_model' => SalesModel::SurpriseBag,
                    ]
                );

                $applicant = $application->user;
                if ($applicant && $applicant->role === UserRole::Customer) {
                    $applicant->update(['role' => UserRole::Merchant]);
                }
            }
        });

        $auditLogger->log(
            $request->user(),
            'merchant_application_reviewed',
            "Memperbarui pengajuan mitra {$application->business_name} dari {$oldStatus} menjadi {$newStatus->value}.",
            $application,
            [
                'old_status' => $oldStatus,
                'new_status' => $newStatus->value,
            ],
            $request->ip()
        );

        return back()->with('success', "Status pengajuan {$application->business_name} diperbarui menjadi {$newStatus->label()}.");
    }
}
