<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\MerchantProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class GovernanceAndFoodRescueTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_toggle_internal_staff_but_super_admin_can_manage_admins_and_settings(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $superAdmin))
            ->assertForbidden();

        // Super Admin buat admin baru
        $this->actingAs($superAdmin)
            ->post(route('super-admin.admin-users.store'), [
                'name' => 'Admin Baru',
                'email' => 'admin.baru@reserve.local',
                'phone' => '081999',
                'password' => 'password123',
            ])
            ->assertRedirect();

        $createdAdmin = User::where('email', 'admin.baru@reserve.local')->firstOrFail();
        $this->assertSame(UserRole::Admin, $createdAdmin->role);

        // Super Admin nonaktifkan admin baru
        $this->actingAs($superAdmin)
            ->patch(route('super-admin.admin-users.toggle', $createdAdmin))
            ->assertRedirect();

        $this->assertFalse($createdAdmin->fresh()->is_active);

        // Super Admin update pengaturan sistem
        SystemSetting::create([
            'key' => 'operational_timezone',
            'label' => 'Zona Waktu',
            'value' => 'Asia/Pontianak',
            'group' => 'operasional',
        ]);

        $this->actingAs($superAdmin)
            ->patch(route('super-admin.settings.update'), [
                'settings' => [
                    ['key' => 'operational_timezone', 'value' => 'Asia/Pontianak (WIB)'],
                ],
            ])
            ->assertRedirect();

        $this->assertSame(
            'Asia/Pontianak (WIB)',
            SystemSetting::where('key', 'operational_timezone')->value('value')
        );

        $this->assertGreaterThanOrEqual(3, AuditLog::count());
    }

    public function test_food_rescue_impact_and_leaderboard_count_only_completed_orders_by_order_count(): void
    {
        $userOne = User::factory()->create(['name' => 'Juara Pesanan', 'role' => UserRole::Customer]);
        $userTwo = User::factory()->create(['name' => 'Belanja Mahal Tapi Sedikit', 'role' => UserRole::Customer]);
        $merchantUser = User::factory()->create(['role' => UserRole::Merchant]);

        $merchant = MerchantProfile::create([
            'user_id' => $merchantUser->id,
            'business_name' => 'Mitra Rescue',
            'business_category' => 'Bakery',
            'phone' => '08123',
            'address' => 'Jl. Rescue',
            'district' => 'Pontianak',
            'operational_hours' => '09.00 - 21.00 WIB',
            'is_verified' => true,
            'is_open' => true,
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        // User 1: 2 pesanan completed bernilai total 20.000
        foreach ([1, 2] as $i) {
            $order = Order::create([
                'order_code' => "RSV-TEST-10{$i}",
                'customer_id' => $userOne->id,
                'merchant_profile_id' => $merchant->id,
                'sales_model_snapshot' => SalesModel::SurpriseBag,
                'merchant_name_snapshot' => $merchant->business_name,
                'merchant_address_snapshot' => $merchant->address,
                'pickup_window_snapshot' => '18:00 - 20:00 WIB',
                'total_amount' => 10000,
                'status' => OrderStatus::Completed,
                'pickup_code' => "PKP-U1{$i}",
                'completed_at' => now('Asia/Pontianak'),
            ]);
            OrderItem::create([
                'order_id' => $order->id,
                'title_snapshot' => 'Paket Hemat',
                'sales_model_snapshot' => SalesModel::SurpriseBag,
                'unit_price_snapshot' => 10000,
                'quantity' => 1,
                'subtotal' => 10000,
            ]);
        }

        // User 2: 1 pesanan completed mahal (500.000) + 2 pesanan masih pending_payment (tidak boleh dihitung)
        $completedExpensive = Order::create([
            'order_code' => 'RSV-TEST-201',
            'customer_id' => $userTwo->id,
            'merchant_profile_id' => $merchant->id,
            'sales_model_snapshot' => SalesModel::SurpriseBag,
            'merchant_name_snapshot' => $merchant->business_name,
            'merchant_address_snapshot' => $merchant->address,
            'pickup_window_snapshot' => '18:00 - 20:00 WIB',
            'total_amount' => 500000,
            'status' => OrderStatus::Completed,
            'pickup_code' => 'PKP-U21',
            'completed_at' => now('Asia/Pontianak'),
        ]);
        OrderItem::create([
            'order_id' => $completedExpensive->id,
            'title_snapshot' => 'Paket Besar',
            'sales_model_snapshot' => SalesModel::SurpriseBag,
            'unit_price_snapshot' => 100000,
            'quantity' => 5,
            'subtotal' => 500000,
        ]);

        Order::create([
            'order_code' => 'RSV-TEST-202',
            'customer_id' => $userTwo->id,
            'merchant_profile_id' => $merchant->id,
            'sales_model_snapshot' => SalesModel::SurpriseBag,
            'merchant_name_snapshot' => $merchant->business_name,
            'merchant_address_snapshot' => $merchant->address,
            'pickup_window_snapshot' => '18:00 - 20:00 WIB',
            'total_amount' => 50000,
            'status' => OrderStatus::PendingPayment,
            'pickup_code' => 'PKP-U22',
        ]);

        $this->get(route('food-rescue'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/FoodRescue')
                ->where('impact.completed_orders', 3)
                ->where('impact.rescued_units', 7)
                ->where('impact.participating_merchants', 1)
                ->where('leaderboard.0.name', 'Juara Pesanan')
                ->where('leaderboard.0.completed_orders', 2)
                ->where('leaderboard.1.name', 'Belanja Mahal Tapi Sedikit')
                ->where('leaderboard.1.completed_orders', 1)
            );
    }
}
