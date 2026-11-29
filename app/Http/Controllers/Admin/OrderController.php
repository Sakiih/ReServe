<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $statusFilter = (string) $request->query('status', 'all');

        $query = Order::with(['customer:id,name,email', 'items'])
            ->latest();

        if ($statusFilter !== 'all' && OrderStatus::tryFrom($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->take(50)->get()->map(fn (Order $order) => [
            'id' => $order->id,
            'order_code' => $order->order_code,
            'customer_name' => $order->customer?->name ?? 'Konsumen',
            'merchant_name' => $order->merchant_name_snapshot,
            'sales_model_label' => $order->sales_model_snapshot->label(),
            'total_amount' => $order->total_amount,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'payment_method' => $order->payment_method,
            'payment_reference' => $order->payment_reference,
            'created_at' => $order->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            'is_demo' => $order->is_demo,
        ]);

        return Inertia::render('Admin/Orders', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'statusOptions' => array_map(fn (OrderStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ], OrderStatus::cases()),
        ]);
    }
}
