<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Listing;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderCheckoutService
{
    public function __construct(
        private readonly SalesModelSwitchService $salesModelSwitchService,
    ) {}

    public function checkout(User $customer, Listing $listing, int $quantity, ?string $notes = null): Order
    {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah pesanan minimal 1.',
            ]);
        }

        return DB::transaction(function () use ($customer, $listing, $quantity, $notes): Order {
            /** @var Listing $lockedListing */
            $lockedListing = Listing::whereKey($listing->id)
                ->lockForUpdate()
                ->firstOrFail();

            $merchant = $this->salesModelSwitchService->resolveActiveModel($lockedListing->merchantProfile);

            if (! $merchant || ! $merchant->is_verified || ! $merchant->is_open) {
                throw ValidationException::withMessages([
                    'listing_id' => 'Mitra saat ini sedang tutup atau belum terverifikasi.',
                ]);
            }

            if (! $lockedListing->is_active || $lockedListing->sales_model !== $merchant->active_sales_model) {
                throw ValidationException::withMessages([
                    'listing_id' => 'Penawaran makanan ini sudah tidak aktif atau tidak sesuai model penjualan aktif mitra.',
                ]);
            }

            if ($lockedListing->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Sisa stok saat ini: {$lockedListing->stock}.",
                ]);
            }

            $lockedListing->decrement('stock', $quantity);

            $unitPrice = $lockedListing->price;
            $subtotal = $unitPrice * $quantity;
            $now = now('Asia/Pontianak');

            $order = Order::create([
                'order_code' => $this->generateUniqueOrderCode($now->format('Ymd')),
                'customer_id' => $customer->id,
                'merchant_profile_id' => $merchant->id,
                'sales_model_snapshot' => $lockedListing->sales_model,
                'merchant_name_snapshot' => $merchant->business_name,
                'merchant_address_snapshot' => "{$merchant->address}, {$merchant->district}",
                'pickup_window_snapshot' => $lockedListing->pickupWindow(),
                'total_amount' => $subtotal,
                'status' => OrderStatus::PendingPayment,
                'payment_method' => 'local_simulation',
                'pickup_code' => $this->generateUniquePickupCode(),
                'notes' => $notes,
                'is_demo' => $lockedListing->is_demo,
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'listing_id' => $lockedListing->id,
                'title_snapshot' => $lockedListing->title,
                'description_snapshot' => $lockedListing->description,
                'sales_model_snapshot' => $lockedListing->sales_model,
                'allergy_info_snapshot' => $lockedListing->allergy_info,
                'consume_before_snapshot' => $lockedListing->consume_before,
                'unit_price_snapshot' => $unitPrice,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            return $order->load('items');
        });
    }

    public function confirmSimulatedPayment(Order $order, string $method): Order
    {
        return DB::transaction(function () use ($order, $method): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->status !== OrderStatus::PendingPayment) {
                throw ValidationException::withMessages([
                    'payment' => 'Pesanan ini tidak berada pada status Menunggu Pembayaran.',
                ]);
            }

            $lockedOrder->update([
                'status' => OrderStatus::Paid,
                'payment_method' => $method,
                'payment_reference' => 'SIM-'.strtoupper(Str::random(8)),
                'paid_at' => now('Asia/Pontianak'),
            ]);

            return $lockedOrder->fresh('items');
        });
    }

    public function cancelOrder(Order $order, string $reason): Order
    {
        return DB::transaction(function () use ($order, $reason): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::with('items')->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedOrder->status, [OrderStatus::PendingPayment, OrderStatus::Paid], true)) {
                throw ValidationException::withMessages([
                    'cancel' => 'Pesanan hanya dapat dibatalkan sebelum diproses atau diambil oleh mitra.',
                ]);
            }

            foreach ($lockedOrder->items as $item) {
                if ($item->listing_id) {
                    Listing::whereKey($item->listing_id)->increment('stock', $item->quantity);
                }
            }

            $nextStatus = $lockedOrder->status === OrderStatus::Paid
                ? OrderStatus::Refunded
                : OrderStatus::Cancelled;

            $lockedOrder->update([
                'status' => $nextStatus,
                'cancelled_at' => now('Asia/Pontianak'),
                'cancellation_reason' => $reason,
            ]);

            return $lockedOrder->fresh('items');
        });
    }

    public function advanceOrderStatus(MerchantProfile $merchant, Order $order, OrderStatus $targetStatus): Order
    {
        if ($order->merchant_profile_id !== $merchant->id) {
            abort(403, 'Anda tidak berwenang memperbarui pesanan milik mitra lain.');
        }

        return DB::transaction(function () use ($order, $targetStatus): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            $allowed = match ($lockedOrder->status) {
                OrderStatus::Paid => OrderStatus::Processing,
                OrderStatus::Processing => OrderStatus::ReadyForPickup,
                default => null,
            };

            if ($allowed !== $targetStatus) {
                throw ValidationException::withMessages([
                    'status' => 'Transisi status pesanan tidak valid dari status saat ini.',
                ]);
            }

            $lockedOrder->update([
                'status' => $targetStatus,
            ]);

            return $lockedOrder->fresh();
        });
    }

    public function validatePickup(MerchantProfile $merchant, string $pickupCode): Order
    {
        $normalizedCode = strtoupper(trim($pickupCode));

        return DB::transaction(function () use ($merchant, $normalizedCode): Order {
            /** @var Order|null $order */
            $order = Order::where('merchant_profile_id', $merchant->id)
                ->where('pickup_code', $normalizedCode)
                ->lockForUpdate()
                ->first();

            if (! $order) {
                throw ValidationException::withMessages([
                    'pickup_code' => 'Kode pengambilan tidak ditemukan pada daftar pesanan toko Anda.',
                ]);
            }

            if ($order->status !== OrderStatus::ReadyForPickup) {
                throw ValidationException::withMessages([
                    'pickup_code' => "Pesanan {$order->order_code} saat ini berstatus {$order->status->label()}, belum berstatus Siap Diambil.",
                ]);
            }

            $now = now('Asia/Pontianak');
            $order->update([
                'status' => OrderStatus::Completed,
                'picked_up_at' => $now,
                'completed_at' => $now,
            ]);

            return $order->fresh();
        });
    }

    private function generateUniqueOrderCode(string $datePrefix): string
    {
        do {
            $code = 'RSV-'.$datePrefix.'-'.strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function generateUniquePickupCode(): string
    {
        do {
            $code = 'PKP-'.strtoupper(Str::random(6));
        } while (Order::where('pickup_code', $code)->exists());

        return $code;
    }
}
