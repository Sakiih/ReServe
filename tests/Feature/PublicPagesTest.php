<?php

namespace Tests\Feature;

use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\FoodCategory;
use App\Models\Listing;
use App\Models\MerchantProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_timezone_uses_asia_pontianak(): void
    {
        $this->assertSame('Asia/Pontianak', config('app.timezone'));
    }

    public function test_home_and_catalog_show_only_active_listings_matching_merchants_active_model(): void
    {
        $merchantUser = User::factory()->create(['role' => UserRole::Merchant]);
        $merchant = MerchantProfile::create([
            'user_id' => $merchantUser->id,
            'business_name' => 'Mitra Uji Katalog',
            'business_category' => 'Bakery',
            'phone' => '081234',
            'address' => 'Jl. Tanjungpura',
            'district' => 'Pontianak Kota',
            'operational_hours' => '08.00 - 20.00 WIB',
            'is_verified' => true,
            'is_open' => true,
            'active_sales_model' => SalesModel::SurpriseBag,
        ]);

        $cat = FoodCategory::create(['name' => 'Roti & Kue', 'slug' => 'roti-dan-kue', 'is_active' => true]);

        $activeListing = Listing::create([
            'merchant_profile_id' => $merchant->id,
            'food_category_id' => $cat->id,
            'sales_model' => SalesModel::SurpriseBag,
            'title' => 'Paket Roti Sore Uji',
            'description' => 'Deskripsi paket',
            'price' => 25000,
            'stock' => 4,
            'pickup_start' => '18:00',
            'pickup_end' => '20:00',
            'is_active' => true,
        ]);

        // Listing dengan model berbeda harus tersembunyi
        $mismatchedListing = Listing::create([
            'merchant_profile_id' => $merchant->id,
            'food_category_id' => $cat->id,
            'sales_model' => SalesModel::IndividualListing,
            'title' => 'Menu Satuan Tersembunyi',
            'description' => 'Tidak sesuai model aktif',
            'price' => 15000,
            'stock' => 4,
            'pickup_start' => '18:00',
            'pickup_end' => '20:00',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Home')
                ->has('demoListings', 1)
            );

        $this->get('/katalog')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('listings', 1)
                ->where('listings.0.id', $activeListing->id)
            );

        $this->get('/katalog?model=individual_listing')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('listings', 0)
            );

        $this->get('/katalog?q=tidakadaitem')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/Catalog')
                ->has('listings', 0)
            );

        $this->get(route('catalog.show', $activeListing))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->component('Public/ListingDetail')
                ->where('listing.id', $activeListing->id)
            );

        $this->get(route('catalog.show', $mismatchedListing))
            ->assertNotFound();
    }

    public function test_how_it_works_and_partner_info_pages_render(): void
    {
        $this->get('/cara-kerja')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Public/HowItWorks'));

        $this->get('/mitra')
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Public/PartnerInfo'));
    }
}
