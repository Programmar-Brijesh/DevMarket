<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'name'              => 'System Administrator',
            'username'          => 'admin',
            'email'             => 'admin@projecthub.com',
            'password'          => Hash::make('password123'),
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        Category::create([
            'name' => 'Laravel Starter Kits',
            'slug' => 'laravel-starter-kits',
            'icon' => 'bi-code-slash'
        ]);
    }

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Seller Operations Studio');
    }

    public function test_admin_can_view_projects_index(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.projects.index'));
        $response->assertStatus(200);
        $response->assertSee('Project Marketplace Catalog');
    }

    public function test_admin_can_view_orders_index(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.orders.index'));
        $response->assertStatus(200);
        $response->assertSee('Customer Sales & Payment Proof Verifications', false);
    }

    public function test_admin_can_view_download_logs(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.downloads.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_sales_reports(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.reports.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_account_settings(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.settings.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_view_seller_profile(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->get(route('admin.profile.index'));
        $response->assertStatus(200);
        $response->assertSee('My Seller Profile');
    }
}
