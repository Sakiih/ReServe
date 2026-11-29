<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\User;
use App\Services\SalesModelSwitchService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderCheckoutAndPickupTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_prevents_overbuying_preserves_snapshot_and_completes_pickup(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $merchantUser = User::factory()->create(['role' => UserRole::Merchant]);
        $merchant = MerchantProfile::create([
            'user_id' => $merchantUser->id,
            'business_name' => 'Toko Snapshot Uji',
            'business_category' => 'Bakery',
            'phone' => '081234',
            'address' => 'Jl. Gajah Mada 1',
            'district' => 'Pontianak Selatan',
            'operational_hours' => '08.00 - 21.00 WIB',
            'is_verified' => true,
            'is_open' => true,
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        $category = FoodCategory::create(['name' => 'Roti', 'slug' => 'roti', 'is_active' => true]);
        $listing = Listing::create([
            'merchant_profile_id' => $merchant->id,
            'food_category_id' => $category->id,
            'sales_model' => SalesModel::SurpriseBag,
            'title' => 'Paket Roti Lama',
            'description' => 'Deskripsi awal paket',
            'price' => 25000,
            'stock' => 2,
            'pickup_start' => '18:00',
            'pickup_end' => '20:00',
            'is_active' => true,
        ]);

        // Gagal jika beli melebihi stok
        $this->actingAs($customer)
            ->post(route('customer.checkout.store'), [
                'listing_id' => $listing->id,
                'quantity' => 5,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(2, $listing->fresh()->stock);

        // Berhasil beli 1 item
        $this->actingAs($customer)
            ->post(route('customer.checkout.store'), [
                'listing_id' => $listing->id,
                'quantity' => 1,
                'notes' => 'Ambil pukul 18.30',
            ])
            ->assertRedirect();

        $this->assertSame(1, $listing->fresh()->stock);
        $order = Order::with('items')->firstOrFail();
        $this->assertSame(OrderStatus::PendingPayment, $order->status);
        $this->assertSame(SalesModel::SurpriseBag, $order->sales_model_snapshot);

        // Simulasi pembayaran lokal
        $this->actingAs($customer)
            ->post(route('customer.orders.pay-simulation', $order), [
                'payment_method' => 'sim_qris',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);

        // Simulasikan listing diubah dan mitra ganti model H+1: snapshot pesanan lama tetap tidak berubah!
        $listing->update(['title' => 'Judul Baru Diubah', 'price' => 99000]);
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 10, 0, 0, 'Asia/Pontianak'));
        app(SalesModelSwitchService::class)->scheduleSwitch($merchant, SalesModel::IndividualListing);
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 10, 0, 0, 'Asia/Pontianak'));
        app(SalesModelSwitchService::class)->resolveActiveModel($merchant);
        Carbon::setTestNow();

        $order->refresh();
        $this->assertSame(SalesModel::SurpriseBag, $order->sales_model_snapshot);
        $this->assertSame('Paket Roti Lama', $order->items->first()->title_snapshot);
        $this->assertSame(25000, $order->items->first()->unit_price_snapshot);

        // Mitra ubah status: Paid -> Processing -> ReadyForPickup
        $this->actingAs($merchantUser)
            ->patch(route('merchant.orders.status', $order), ['status' => OrderStatus::Processing->value])
            ->assertRedirect();
        $this->actingAs($merchantUser)
            ->patch(route('merchant.orders.status', $order), ['status' => OrderStatus::ReadyForPickup->value])
            ->assertRedirect();

        // Validasi kode salah ditolak
        $this->actingAs($merchantUser)
            ->post(route('merchant.orders.validate-pickup'), ['pickup_code' => 'PKP-SALAH'])
            ->assertSessionHasErrors('pickup_code');

        // Validasi kode benar -> Completed
        $this->actingAs($merchantUser)
            ->post(route('merchant.orders.validate-pickup'), ['pickup_code' => $order->pickup_code])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Completed, $order->fresh()->status);
    }

    public function test_cancelling_order_restores_listing_stock(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $merchantUser = User::factory()->create(['role' => UserRole::Merchant]);
        $merchant = MerchantProfile::create([
            'user_id' => $merchantUser->id,
            'business_name' => 'Mitra Cancel Uji',
            'business_category' => 'Kafe',
            'phone' => '08111',
            'address' => 'Jl. C',
            'district' => 'Kota',
            'operational_hours' => '08.00 - 20.00 WIB',
            'is_verified' => true,
            'is_open' => true,
            'active_sales_model' => SalesModel::IndividualListing,
        ]);

        $cat = FoodCategory::create(['name' => 'Kopi', 'slug' => 'kopi', 'is_active' => true]);
        $listing = Listing::create([
            'merchant_profile_id' => $merchant->id,
            'food_category_id' => $cat->id,
            'sales_model' => SalesModel::IndividualListing,
            'title' => 'Pastry Uji',
            'description' => 'Deskripsi',
            'price' => 15000,
            'stock' => 4,
            'pickup_start' => '17:00',
            'pickup_end' => '19:00',
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.checkout.store'), [
                'listing_id' => $listing->id,
                'quantity' => 2,
            ]);

        $this->assertSame(2, $listing->fresh()->stock);
        $order = Order::firstOrFail();

        $this->actingAs($customer)
            ->post(route('customer.orders.cancel', $order), [
                'cancellation_reason' => 'Berubah rencana.',
            ])
            ->assertRedirect();

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(4, $listing->fresh()->stock);
    }
}
