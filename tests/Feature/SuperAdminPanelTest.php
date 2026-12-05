<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\SuperAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperAdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected SuperAdmin $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = SuperAdmin::create([
            'name' => 'Master Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@projecthub.com',
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_superadmin_login_page_renders(): void
    {
        $response = $this->get(route('superadmin.login'));
        $response->assertStatus(200);
        $response->assertSee('SuperAdmin Master Login');
    }

    public function test_superadmin_can_authenticate(): void
    {
        $response = $this->post(route('superadmin.login.submit'), [
            'email' => 'superadmin@projecthub.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('superadmin.dashboard'));
        $this->assertAuthenticatedAs($this->superAdmin, 'superadmin');
    }

    public function test_superadmin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->get(route('superadmin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Master Control Center Dashboard');
    }

    public function test_superadmin_can_view_admins_index(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->get(route('superadmin.admins.index'));
        $response->assertStatus(200);
        $response->assertSee('Seller Accounts Management');
    }

    public function test_superadmin_can_create_new_admin(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->post(route('superadmin.admins.store'), [
            'name' => 'Test Admin',
            'username' => 'testadmin',
            'email' => 'testadmin@projecthub.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('superadmin.admins.index'));
        $this->assertDatabaseHas('admins', ['username' => 'testadmin']);
    }

    public function test_superadmin_can_access_system_operations(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->get(route('superadmin.system.index'));
        $response->assertStatus(200);
        $response->assertSee('Operations Control Center');
    }
}
