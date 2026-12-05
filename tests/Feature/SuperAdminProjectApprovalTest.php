<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Project;
use App\Models\SuperAdmin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminProjectApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected SuperAdmin $superAdmin;
    protected Admin $admin;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = SuperAdmin::create([
            'name' => 'Root SuperAdmin',
            'username' => 'superadmin',
            'email' => 'superadmin@projecthub.com',
            'password' => bcrypt('password123'),
        ]);

        $this->admin = Admin::create([
            'name'              => 'Staff Admin',
            'username'          => 'staffadmin',
            'email'             => 'admin@projecthub.com',
            'password'          => bcrypt('password123'),
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        $this->category = Category::create([
            'name' => 'Laravel Scripts',
            'slug' => 'laravel-scripts',
        ]);
    }

    public function test_admin_created_project_defaults_to_pending_approval(): void
    {
        $response = $this->actingAs($this->admin, 'admin')->post(route('admin.projects.store'), [
            'category_id' => $this->category->id,
            'title' => 'Admin Submitted CRM',
            'technology' => 'Laravel / Vue',
            'project_type' => 'Full Application',
            'short_description' => 'Pending CRM system',
            'description' => 'Full description of pending CRM system',
            'price' => 50.00,
            'status' => 'published',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('projects', [
            'title' => 'Admin Submitted CRM',
            'admin_id' => $this->admin->id,
            'approval_status' => 'pending',
        ]);
    }

    public function test_pending_project_is_hidden_from_public_marketplace(): void
    {
        $project = Project::create([
            'admin_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'title' => 'Pending Hidden Asset',
            'slug' => 'pending-hidden-asset',
            'technology' => 'PHP',
            'project_type' => 'Script',
            'short_description' => 'Hidden asset',
            'description' => 'Full description of hidden asset',
            'price' => 45.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'pending',
        ]);

        $response = $this->get(route('marketplace.index'));
        $response->assertDontSee('Pending Hidden Asset');
    }

    public function test_superadmin_can_approve_project_and_make_it_public(): void
    {
        $project = Project::create([
            'admin_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'title' => 'Pending Hidden Asset',
            'slug' => 'pending-hidden-asset',
            'technology' => 'PHP',
            'project_type' => 'Script',
            'short_description' => 'Hidden asset',
            'description' => 'Full description of hidden asset',
            'price' => 45.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'pending',
        ]);

        $approveResponse = $this->actingAs($this->superAdmin, 'superadmin')
            ->post(route('superadmin.projects.approve', $project->id));

        $approveResponse->assertStatus(302);
        $this->assertEquals('approved', $project->fresh()->approval_status);

        $publicResponse = $this->get(route('projects.show', $project->fresh()->slug));
        $publicResponse->assertStatus(200);
        $publicResponse->assertSee('Pending Hidden Asset');
    }

    public function test_superadmin_can_view_admin_details_and_uploaded_projects(): void
    {
        $project = Project::create([
            'admin_id' => $this->admin->id,
            'category_id' => $this->category->id,
            'title' => 'Admin Specific Project',
            'slug' => 'admin-specific-project',
            'technology' => 'Laravel',
            'project_type' => 'App',
            'short_description' => 'Admin project',
            'description' => 'Full description',
            'price' => 30.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->get(route('superadmin.admins.show', $this->admin->id));

        $response->assertStatus(200);
        $response->assertSee('Staff Admin');
        $response->assertSee('Admin Specific Project');
    }
}
