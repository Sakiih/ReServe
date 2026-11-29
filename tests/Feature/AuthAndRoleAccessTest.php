<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_always_creates_customer_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Konsumen Uji',
            'email' => 'uji.konsumen@example.com',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'super_admin',
        ]);

        $response->assertRedirect(route('customer.dashboard'));

        $user = User::where('email', 'uji.konsumen@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer, $user->role);
        $this->assertTrue($user->is_active);
    }

    public function test_inactive_user_cannot_login_or_access_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::Customer,
            'is_active' => false,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_role_isolation_prevents_cross_role_dashboard_access(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);
        $merchant = User::factory()->create(['role' => UserRole::Merchant]);
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $superAdmin = User::factory()->create(['role' => UserRole::SuperAdmin]);

        $this->actingAs($customer)->get(route('customer.dashboard'))->assertOk();
        $this->actingAs($customer)->get(route('merchant.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('super-admin.dashboard'))->assertForbidden();

        $this->actingAs($merchant)->get(route('merchant.dashboard'))->assertOk();
        $this->actingAs($merchant)->get(route('customer.dashboard'))->assertForbidden();
        $this->actingAs($merchant)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($merchant)->get(route('super-admin.dashboard'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('super-admin.dashboard'))->assertForbidden();

        $this->actingAs($superAdmin)->get(route('super-admin.dashboard'))->assertOk();
    }
}
