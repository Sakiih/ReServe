<?php

namespace App\Http\Controllers\Customer;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Order;
use App\Services\OrderCheckoutService;
use App\Services\SalesModelSwitchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function checkoutForm(
        Request $request,
        Listing $listing,
        SalesModelSwitchService $switchService
    ): Response|RedirectResponse {
        $listing->load(['merchantProfile', 'category']);
        $merchant = $listing->merchantProfile;

        if ($merchant) {
            $merchant = $switchService->resolveActiveModel($merchant);
        }

        if (! $merchant
            || ! $merchant->is_verified
            || ! $merchant->is_open
            || ! $listing->is_active
            || $listing->stock < 1
            || $listing->sales_model !== $merchant->active_sales_model
        ) {
            return redirect()->route('catalog.index')->with('error', 'Penawaran makanan ini sudah habis atau tidak tersedia.');
        }

        $requestedQty = max(1, (int) $request->query('qty', 1));
        $initialQty = min($requestedQty, $listing->stock);

        return Inertia::render('Customer/Checkout', [
            'listing' => [
                'id' => $listing->id,
                'title' => $listing->title,
                'sales_model_label' => $listing->sales_model->label(),
                'merchant_name' => $merchant->business_name,
                'merchant_address' => "{$merchant->address}, {$merchant->district}",
                'pickup_window' => $listing->pickupWindow(),
                'price' => $listing->price,
                'stock' => $listing->stock,
                'allergy_info' => $listing->allergy_info,
                'consume_before' => $listing->consume_before,
                'is_demo' => $listing->is_demo,
            ],
            'initialQuantity' => $initialQty,
        ]);
    }

    public function store(Request $request, OrderCheckoutService $checkoutService): RedirectResponse
    {
        $validated = $request->validate([
            'listing_id' => ['required', 'integer', 'exists:listings,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.min' => 'Jumlah pesanan minimal 1.',
        ]);

        $listing = Listing::findOrFail($validated['listing_id']);

        $order = $checkoutService->checkout(
            $request->user(),
            $listing,
            (int) $validated['quantity'],
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat. Lanjutkan simulasi pembayaran lokal untuk mengaktifkan pesanan.");
    }

    public function index(Request $request): Response
    {
        $statusFilter = (string) $request->query('status', 'all');

        $query = $request->user()
            ->orders()
            ->with('items')
            ->latest();

        if ($statusFilter !== 'all' && OrderStatus::tryFrom($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        $orders = $query->get()->map(fn (Order $order) => [
            'id' => $order->id,
            'order_code' => $order->order_code,
            'merchant_name' => $order->merchant_name_snapshot,
            'sales_model_label' => $order->sales_model_snapshot->label(),
            'pickup_window' => $order->pickup_window_snapshot,
            'total_amount' => $order->total_amount,
            'status' => $order->status->value,
            'status_label' => $order->status->label(),
            'pickup_code' => $order->pickup_code,
            'created_at' => $order->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
            'items_summary' => $order->items->map(fn ($item) => "{$item->title_snapshot} (x{$item->quantity})")->implode(', '),
            'is_demo' => $order->is_demo,
        ]);

        return Inertia::render('Customer/Orders', [
            'orders' => $orders,
            'statusFilter' => $statusFilter,
            'statusOptions' => array_map(fn (OrderStatus $s) => [
                'value' => $s->value,
                'label' => $s->label(),
            ], OrderStatus::cases()),
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        if ($order->customer_id !== $request->user()->id) {
            abort(403, 'Anda tidak berwenang melihat pesanan ini.');
        }

        $order->load('items');

        return Inertia::render('Customer/OrderDetail', [
            'order' => [
                'id' => $order->id,
                'order_code' => $order->order_code,
                'merchant_name' => $order->merchant_name_snapshot,
                'merchant_address' => $order->merchant_address_snapshot,
                'sales_model_label' => $order->sales_model_snapshot->label(),
                'pickup_window' => $order->pickup_window_snapshot,
                'total_amount' => $order->total_amount,
                'status' => $order->status->value,
                'status_label' => $order->status->label(),
                'payment_method' => $order->payment_method,
                'payment_reference' => $order->payment_reference,
                'paid_at' => $order->paid_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'pickup_code' => $order->pickup_code,
                'picked_up_at' => $order->picked_up_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'completed_at' => $order->completed_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'cancelled_at' => $order->cancelled_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'cancellation_reason' => $order->cancellation_reason,
                'notes' => $order->notes,
                'is_demo' => $order->is_demo,
                'created_at' => $order->created_at?->timezone('Asia/Pontianak')->format('d M Y H:i'),
                'can_pay' => $order->status === OrderStatus::PendingPayment,
                'can_cancel' => in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Paid], true),
                'show_pickup_code' => in_array($order->status, [OrderStatus::Paid, OrderStatus::Processing, OrderStatus::ReadyForPickup], true),
                'items' => $order->items->map(fn ($item) => [
                    'id' => $item->id,
                    'title' => $item->title_snapshot,
                    'description' => $item->description_snapshot,
                    'sales_model_label' => $item->sales_model_snapshot->label(),
                    'allergy_info' => $item->allergy_info_snapshot,
                    'consume_before' => $item->consume_before_snapshot,
                    'unit_price' => $item->unit_price_snapshot,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                ]),
            ],
        ]);
    }

    public function paySimulation(
        Request $request,
        Order $order,
        OrderCheckoutService $checkoutService
    ): RedirectResponse {
        if ($order->customer_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(['sim_qris', 'sim_transfer', 'sim_ewallet'])],
        ]);

        $checkoutService->confirmSimulatedPayment($order, $validated['payment_method']);

        return back()->with('success', 'Simulasi pembayaran lokal berhasil dikonfirmasi. Pesanan kini diteruskan ke mitra.');
    }

    public function cancel(
        Request $request,
        Order $order,
        OrderCheckoutService $checkoutService
    ): RedirectResponse {
        if ($order->customer_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:255'],
        ], [
            'cancellation_reason.required' => 'Alasan pembatalan wajib diisi.',
        ]);

        $checkoutService->cancelOrder($order, $validated['cancellation_reason']);

        return back()->with('success', 'Pesanan dibatalkan dan stok penawaran dikembalikan.');
    }
}
