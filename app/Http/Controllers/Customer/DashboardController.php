<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $activeOrders = $user->orders()
            ->whereIn('status', [
                OrderStatus::PendingPayment,
                OrderStatus::Paid,
                OrderStatus::Processing,
                OrderStatus::ReadyForPickup,
            ])
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'order_code' => $order->order_code,
                'merchant_name' => $order->merchant_name_snapshot,
                'total_amount' => $order->total_amount,
                'status' => $order->status->value,
                'status_label' => $order->status->label(),
                'pickup_code' => $order->pickup_code,
                'pickup_window' => $order->pickup_window_snapshot,
            ]);

        $completedOrdersCount = $user->orders()
            ->where('status', OrderStatus::Completed)
            ->count();

        $latestApplication = $user->merchantApplications()->latest()->first();

        return Inertia::render('Customer/Dashboard', [
            'activeOrders' => $activeOrders,
            'completedOrdersCount' => $completedOrdersCount,
            'latestApplication' => $latestApplication ? [
                'id' => $latestApplication->id,
                'business_name' => $latestApplication->business_name,
                'status' => $latestApplication->status->value,
                'status_label' => $latestApplication->status->label(),
            ] : null,
        ]);
    }
}
