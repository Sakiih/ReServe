<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MerchantApplicationStatus;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\MerchantApplication;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $pendingApplications = MerchantApplication::with('user:id,name,email')
            ->whereIn('status', [
                MerchantApplicationStatus::PendingVerification,
                MerchantApplicationStatus::InSurvey,
                MerchantApplicationStatus::NeedsRevision,
            ])
            ->latest()
            ->take(8)
            ->get()
            ->map(fn (MerchantApplication $app) => [
                'id' => $app->id,
                'business_name' => $app->business_name,
                'owner_name' => $app->owner_name,
                'district' => $app->district,
                'status' => $app->status->value,
                'status_label' => $app->status->label(),
                'created_at' => $app->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            ]);

        return Inertia::render('Admin/Dashboard', [
            'pendingApplications' => $pendingApplications,
            'stats' => [
                'pending_applications' => MerchantApplication::where('status', MerchantApplicationStatus::PendingVerification)->count(),
                'in_survey_applications' => MerchantApplication::where('status', MerchantApplicationStatus::InSurvey)->count(),
                'verified_merchants' => MerchantProfile::where('is_verified', true)->count(),
                'active_users' => User::where('is_active', true)->count(),
                'completed_orders' => Order::where('status', OrderStatus::Completed)->count(),
            ],
        ]);
    }
}
