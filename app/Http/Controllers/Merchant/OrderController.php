<?php

namespace App\Http\Controllers\Merchant;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404);
        }

        $statusFilter = (string) $request->query('status', 'all');

        $query = $merchant->orders()
            ->with(['customer:id,name,phone', 'items'])
            ->latest();

        if ($statusFilter !== 'all' && OrderStatus::tryFrom($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->get()->map(fn (Order $order) => [
            'id' => $order->id,
            'order_code' => $order->order_code,
            'customer_name' => $order->customer?->name ?? 'Konsumen',
            'customer_phone' => $order->customer?->phone ?? '-',
            'sales_model_label' => $order->sales_model_snapshot->label(),
            'pickup_window' => $order->pickup_window_snapshot,
            'total_amount' => $order->total_amount,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'notes' => $order->notes,
            'next_status' => match ($order->status) {
                OrderStatus::Paid => OrderStatus::Processing->value,
                OrderStatus::Processing => OrderStatus::ReadyForPickup->value,
                default => null,
            },
            'next_status_label' => match ($order->status) {
                OrderStatus::Paid => 'Mulai Proses Pesanan',
                OrderStatus::Processing => 'Tandai Siap Diambil',
                default => null,
            },
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'title' => $item->title_snapshot,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
            ]),
            'created_at' => $order->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
        ]);

        return Inertia::render('Merchant/Orders', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'statusOptions' => array_map(fn (OrderStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ], OrderStatus::cases()),
        ]);
    }

    public function updateStatus(
        Request $request,
        Order $order,
        OrderCheckoutService $checkoutService
    ): RedirectResponse {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in([
                OrderStatus::Processing->value,
                OrderStatus::ReadyForPickup->value,
            ])],
        ]);

        $targetStatus = OrderStatus::from($validated['status']);
        $checkoutService->advanceOrderStatus($merchant, $order, $targetStatus);

        return back()->with('success', "Status pesanan {$order->order_code} diperbarui menjadi {$targetStatus->label()}.");
    }

    public function validatePickup(
        Request $request,
        OrderCheckoutService $checkoutService
    ): RedirectResponse {
        $merchant = $request->user()->merchantProfile;
        if (! $merchant) {
            abort(404);
        }

        $validated = $request->validate([
            'pickup_code' => ['required', 'string', 'max:20'],
        ], [
            'pickup_code.required' => 'Kode pengambilan wajib dimasukkan.',
        ]);

        $completedOrder = $checkoutService->validatePickup($merchant, $validated['pickup_code']);

        return back()->with('success', "Pengambilan pesanan {$completedOrder->order_code} tervalidasi. Status kini Selesai.");
    }
}
