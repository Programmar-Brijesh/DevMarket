<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminExpansionTest extends TestCase
{
    use RefreshDatabase;

    protected SuperAdmin $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = SuperAdmin::create([
            'name' => 'Root SuperAdmin',
            'username' => 'superadmin',
            'email' => 'superadmin@projecthub.com',
            'password' => bcrypt('password123'),
        ]);
    }

    public function test_superadmin_can_access_categories_index(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->get(route('superadmin.categories.index'));

        $response->assertStatus(200);
        $response->assertSee('Categories Management');
    }

    public function test_superadmin_can_create_category(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->post(route('superadmin.categories.store'), [
                'name' => 'AI & ML Tools',
                'icon' => 'bi-robot',
                'description' => 'Artificial Intelligence & Machine Learning Scripts',
            ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('categories', [
            'name' => 'AI & ML Tools',
            'slug' => 'ai-ml-tools',
        ]);
    }

    public function test_superadmin_can_access_users_index(): void
    {
        User::factory()->create(['name' => 'John Customer']);

        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->get(route('superadmin.users.index'));

        $response->assertStatus(200);
        $response->assertSee('John Customer');
    }

    public function test_superadmin_can_access_downloads_index(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->get(route('superadmin.downloads.index'));

        $response->assertStatus(200);
        $response->assertSee('Download Audit Logs');
    }

    public function test_superadmin_can_update_platform_settings(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'DevMarket Pro',
                'site_email' => 'support@devmarket.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '15',
                'maintenance_mode' => '0',
            ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'DevMarket Pro',
        ]);
    }
}
