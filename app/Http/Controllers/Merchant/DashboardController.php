<?php

namespace App\Http\Controllers\Merchant;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Services\SalesModelSwitchService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request, SalesModelSwitchService $switchService): Response
    {
        $merchant = $request->user()->merchantProfile;
        if ($merchant) {
            $merchant = $switchService->resolveActiveModel($merchant);
        }

        if (! $merchant) {
            return Inertia::render('Merchant/Dashboard', [
                'merchant' => null,
                'pendingOrders' => [],
                'stats' => [
                    'active_listings_count' => 0,
                    'completed_orders_count' => 0,
                ],
            ]);
        }

        $pendingOrders = $merchant->orders()
            ->with('customer:id,name')
            ->whereIn('status', [
                OrderStatus::Paid,
                OrderStatus::Processing,
                OrderStatus::ReadyForPickup,
            ])
            ->latest()
            ->take(8)
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'order_code' => $order->order_code,
                'customer_name' => $order->customer?->name ?? 'Konsumen',
                'total_amount' => $order->total_amount,
                'status' => $order->status->value,
                'status_label' => $order->status->label(),
                'pickup_window' => $order->pickup_window_snapshot,
            ]);

        return Inertia::render('Merchant/Dashboard', [
            'merchant' => [
                'business_name' => $merchant->business_name,
                'is_verified' => $merchant->is_verified,
                'is_open' => $merchant->is_open,
                'active_sales_model' => $merchant->active_sales_model->value,
                'active_sales_model_label' => $merchant->active_sales_model->label(),
                'pending_sales_model' => $merchant->pending_sales_model?->value,
                'pending_sales_model_label' => $merchant->pending_sales_model?->label(),
                'pending_model_effective_date' => $merchant->pending_model_effective_date?->format('Y-m-d'),
            ],
            'pendingOrders' => $pendingOrders,
            'stats' => [
                'active_listings_count' => $merchant->listings()
                    ->where('sales_model', $merchant->active_sales_model)
                    ->where('is_active', true)
                    ->count(),
                'completed_orders_count' => $merchant->orders()
                    ->where('status', OrderStatus::Completed)
                    ->count(),
            ],
        ]);
    }
}
