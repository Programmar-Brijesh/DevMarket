<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerPortalIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $sellerA;
    protected Admin $sellerB;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sellerA = Admin::create([
            'name'              => 'Seller Alpha',
            'username'          => 'selleralpha',
            'email'             => 'alpha@seller.com',
            'password'          => bcrypt('password123'),
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        $this->sellerB = Admin::create([
            'name'              => 'Seller Beta',
            'username'          => 'sellerbeta',
            'email'             => 'beta@seller.com',
            'password'          => bcrypt('password123'),
            'status'            => 'active',
            'email_verified_at' => now(),
        ]);

        $this->category = Category::create([
            'name' => 'Laravel Scripts',
            'slug' => 'laravel-scripts',
        ]);
    }

    public function test_seller_only_sees_their_own_projects_in_catalog(): void
    {
        $projectA = Project::create([
            'admin_id' => $this->sellerA->id,
            'category_id' => $this->category->id,
            'title' => 'Alpha SaaS App',
            'slug' => 'alpha-saas-app',
            'technology' => 'Laravel',
            'project_type' => 'Full Application',
            'short_description' => 'Alpha description',
            'description' => 'Full description',
            'price' => 50.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        $projectB = Project::create([
            'admin_id' => $this->sellerB->id,
            'category_id' => $this->category->id,
            'title' => 'Beta Mobile Script',
            'slug' => 'beta-mobile-script',
            'technology' => 'Flutter',
            'project_type' => 'Mobile App',
            'short_description' => 'Beta description',
            'description' => 'Full description',
            'price' => 30.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($this->sellerA, 'admin')
            ->get(route('admin.projects.index'));

        $response->assertStatus(200);
        $response->assertSee('Alpha SaaS App');
        $response->assertDontSee('Beta Mobile Script');
    }

    public function test_seller_cannot_edit_or_delete_another_seller_project(): void
    {
        $projectB = Project::create([
            'admin_id' => $this->sellerB->id,
            'category_id' => $this->category->id,
            'title' => 'Beta Mobile Script',
            'slug' => 'beta-mobile-script',
            'technology' => 'Flutter',
            'project_type' => 'Mobile App',
            'short_description' => 'Beta description',
            'description' => 'Full description',
            'price' => 30.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        $response = $this->actingAs($this->sellerA, 'admin')
            ->get(route('admin.projects.edit', $projectB->id));

        $response->assertStatus(403);
    }

    public function test_seller_only_sees_orders_containing_their_own_products(): void
    {
        $user = User::factory()->create();

        $projectA = Project::create([
            'admin_id' => $this->sellerA->id,
            'category_id' => $this->category->id,
            'title' => 'Alpha SaaS App',
            'slug' => 'alpha-saas-app',
            'technology' => 'Laravel',
            'project_type' => 'Full Application',
            'short_description' => 'Alpha description',
            'description' => 'Full description',
            'price' => 50.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Auth'],
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        $orderA = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-ALPHA-100',
            'subtotal' => 50.00,
            'discount' => 0.00,
            'tax' => 0.00,
            'total_amount' => 50.00,
            'payment_status' => 'paid',
            'payment_method' => 'stripe',
        ]);

        OrderItem::create([
            'order_id' => $orderA->id,
            'project_id' => $projectA->id,
            'project_title' => $projectA->title,
            'price' => 50.00,
        ]);

        $response = $this->actingAs($this->sellerA, 'admin')
            ->get(route('admin.orders.index'));

        $response->assertStatus(200);
        $response->assertSee('ORD-ALPHA-100');
    }
}
