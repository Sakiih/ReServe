<?php

namespace Tests\Feature;

use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\MerchantProfile;
use App\Models\User;
use App\Services\SalesModelSwitchService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesModelAndListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_model_switch_takes_effect_next_day_in_asia_pontianak(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 1, 14, 0, 0, 'Asia/Pontianak'));

        $merchantUser = User::factory()->create(['role' => UserRole::Merchant]);
        $merchant = MerchantProfile::create([
            'user_id' => $merchantUser->id,
            'business_name' => 'Bakery Pontianak',
            'business_category' => 'Bakery',
            'phone' => '0811111',
            'address' => 'Jl. Ahmad Yani',
            'district' => 'Pontianak Tenggara',
            'operational_hours' => '08.00 - 21.00 WIB',
            'is_verified' => true,
            'is_open' => true,
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        $category = FoodCategory::create([
            'name' => 'Roti',
            'slug' => 'roti',
            'is_active' => true,
        ]);

        $oldListing = Listing::create([
            'merchant_profile_id' => $merchant->id,
            'food_category_id' => $category->id,
            'sales_model' => SalesModel::SurpriseBag,
            'title' => 'Paket Roti Harian',
            'description' => 'Paket surplus',
            'price' => 20000,
            'stock' => 5,
            'pickup_start' => '18:00',
            'pickup_end' => '20:00',
            'is_active' => true,
        ]);

        // Ajukan pindah ke Individual Listing hari ini (1 Des 2026)
        $this->actingAs($merchantUser)
            ->post(route('merchant.profile.sales-model'), [
                'sales_model' => SalesModel::IndividualListing->value,
            ])
            ->assertRedirect();

        $merchant->refresh();
        // Hari ini tetap SurpriseBag, jadwal aktif besok (2 Des 2026)
        $this->assertSame(SalesModel::SurpriseBag, $merchant->active_sales_model);
        $this->assertSame(SalesModel::IndividualListing, $merchant->pending_sales_model);
        $this->assertSame('2026-12-02', $merchant->pending_model_effective_date->toDateString());
        $this->assertTrue($oldListing->fresh()->is_active);

        // Maju ke hari berikutnya pukul 00:05 WIB
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 0, 5, 0, 'Asia/Pontianak'));

        $resolved = app(SalesModelSwitchService::class)->resolveActiveModel($merchant);
        $this->assertSame(SalesModel::IndividualListing, $resolved->active_sales_model);
        $this->assertNull($resolved->pending_sales_model);
        // Listing SurpriseBag lama otomatis dinonaktifkan
        $this->assertFalse($oldListing->fresh()->is_active);

        // Tidak boleh mengaktifkan kembali listing model lama
        $this->actingAs($merchantUser)
            ->patch(route('merchant.listings.toggle', $oldListing))
            ->assertSessionHas('error');

        $this->assertFalse($oldListing->fresh()->is_active);

        Carbon::setTestNow();
    }

    public function test_merchant_cannot_modify_another_merchants_listing(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Merchant]);
        $otherMerchant = User::factory()->create(['role' => UserRole::Merchant]);

        $ownerProfile = MerchantProfile::create([
            'user_id' => $owner->id,
            'business_name' => 'Owner Store',
            'business_category' => 'Kafe',
            'phone' => '08111',
            'address' => 'Jl. A',
            'district' => 'Kota',
            'operational_hours' => '09.00 - 20.00 WIB',
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        MerchantProfile::create([
            'user_id' => $otherMerchant->id,
            'business_name' => 'Other Store',
            'business_category' => 'Kafe',
            'phone' => '08222',
            'address' => 'Jl. B',
            'district' => 'Kota',
            'operational_hours' => '09.00 - 20.00 WIB',
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        $category = FoodCategory::create(['name' => 'Pastry', 'slug' => 'pastry', 'is_active' => true]);
        $listing = Listing::create([
            'merchant_profile_id' => $ownerProfile->id,
            'food_category_id' => $category->id,
            'sales_model' => SalesModel::SurpriseBag,
            'title' => 'Paket Owner',
            'description' => 'Deskripsi',
            'price' => 15000,
            'stock' => 3,
            'pickup_start' => '18:00',
            'pickup_end' => '20:00',
            'is_active' => true,
        ]);

        $this->actingAs($otherMerchant)
            ->delete(route('merchant.listings.destroy', $listing))
            ->assertForbidden();

        $this->assertDatabaseHas('listings', ['id' => $listing->id]);
    }
}
