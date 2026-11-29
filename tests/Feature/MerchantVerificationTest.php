<?php

namespace Tests\Feature;

use App\Enums\MerchantApplicationStatus;
use App\Enums\SalesModel;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\MerchantApplication;
use App\Models\MerchantProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_merchant_application_and_admin_can_approve(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($customer)
            ->post(route('customer.merchant-application.store'), [
                'business_name' => 'Warung Surplus Sejahtera',
                'business_category' => 'Rumah Makan',
                'owner_name' => 'Siti Aminah',
                'phone' => '081299998888',
                'address' => 'Jl. Merdeka No. 10',
                'district' => 'Pontianak Kota',
                'operational_hours' => '09.00 - 21.00 WIB',
                'supporting_notes' => 'Siap disurvei hari kerja.',
            ])
            ->assertRedirect();

        $application = MerchantApplication::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(MerchantApplicationStatus::PendingVerification, $application->status);

        // Admin jadwal survei
        $this->actingAs($admin)
            ->patch(route('admin.applications.review', $application), [
                'status' => MerchantApplicationStatus::InSurvey->value,
                'survey_scheduled_at' => '2026-12-01 10:00:00',
                'survey_notes' => 'Jadwal kunjungan lokasi.',
            ])
            ->assertRedirect();

        $this->assertSame(MerchantApplicationStatus::InSurvey, $application->fresh()->status);

        // Admin setujui pengajuan
        $this->actingAs($admin)
            ->patch(route('admin.applications.review', $application), [
                'status' => MerchantApplicationStatus::Approved->value,
                'review_notes' => 'Layak dan memenuhi syarat.',
            ])
            ->assertRedirect();

        $customer->refresh();
        $this->assertSame(UserRole::Merchant, $customer->role);

        $profile = MerchantProfile::where('user_id', $customer->id)->firstOrFail();
        $this->assertTrue($profile->is_verified);
        $this->assertSame(SalesModel::SurpriseBag, $profile->active_sales_model);

        $this->assertGreaterThanOrEqual(2, AuditLog::where('action', 'merchant_application_reviewed')->count());
    }

    public function test_customer_cannot_access_admin_application_review_endpoint(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $application = MerchantApplication::create([
            'user_id' => $customer->id,
            'business_name' => 'Bakery Uji',
            'business_category' => 'Bakery',
            'owner_name' => 'Pemilik Uji',
            'phone' => '081234',
            'address' => 'Jl. Uji',
            'district' => 'Pontianak',
            'operational_hours' => '08.00 - 20.00 WIB',
            'status' => MerchantApplicationStatus::PendingVerification,
        ]);

        $this->actingAs($customer)
            ->patch(route('admin.applications.review', $application), [
                'status' => MerchantApplicationStatus::Approved->value,
            ])
            ->assertForbidden();
    }
}
