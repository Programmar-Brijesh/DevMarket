<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SellerRegistrationApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_self_registered_seller_has_pending_status(): void
    {
        $response = $this->post('/admin/register', [
            'name'                  => 'New Seller',
            'username'              => 'newseller',
            'email'                 => 'newseller@example.com',
            'password'              => 'Password1!',
            'password_confirmation' => 'Password1!',
        ]);

        $this->assertDatabaseHas('admins', [
            'email'  => 'newseller@example.com',
            'status' => 'pending',
        ]);
    }

    public function test_pending_seller_cannot_access_seller_studio(): void
    {
        $admin = Admin::factory()->create(['status' => 'pending', 'email_verified_at' => now()]);

        $response = $this->actingAs($admin, 'admin')
            ->get('/admin/dashboard');

        // Should be redirected to pending page, not dashboard
        $response->assertRedirect('/admin/pending');
    }

    public function test_unverified_pending_seller_redirected_to_verify(): void
    {
        $admin = Admin::factory()->create(['status' => 'pending', 'email_verified_at' => null]);

        $response = $this->actingAs($admin, 'admin')
            ->get('/admin/dashboard');

        $response->assertRedirect('/admin/email/verify');
    }

    public function test_superadmin_can_approve_pending_seller(): void
    {
        $superAdmin = \App\Models\SuperAdmin::factory()->create();
        $admin      = Admin::factory()->create(['status' => 'pending']);

        $this->actingAs($superAdmin, 'superadmin')
            ->patch("/superadmin/admins/{$admin->id}/approve");

        $this->assertDatabaseHas('admins', [
            'id'     => $admin->id,
            'status' => 'active',
        ]);
    }

    public function test_superadmin_can_reject_pending_seller(): void
    {
        $superAdmin = \App\Models\SuperAdmin::factory()->create();
        $admin      = Admin::factory()->create(['status' => 'pending']);

        $this->actingAs($superAdmin, 'superadmin')
            ->patch("/superadmin/admins/{$admin->id}/reject");

        $this->assertDatabaseHas('admins', [
            'id'     => $admin->id,
            'status' => 'suspended',
        ]);
    }

    public function test_active_seller_can_access_dashboard(): void
    {
        $admin = Admin::factory()->create(['status' => 'active', 'email_verified_at' => now()]);

        $response = $this->actingAs($admin, 'admin')
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_seller_can_update_profile_bio_and_social_links(): void
    {
        $admin = Admin::factory()->create(['status' => 'active', 'email_verified_at' => now()]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/profile', [
                'bio'      => 'I build awesome PHP apps.',
                'website'  => 'https://mysite.com',
                'github'   => 'mygithub',
                'twitter'  => 'mytwitter',
                'linkedin' => 'mylinkedin',
            ]);

        $this->assertDatabaseHas('admins', [
            'id'      => $admin->id,
            'bio'     => 'I build awesome PHP apps.',
            'github'  => 'mygithub',
        ]);
    }
}
