<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSettingsWishlistOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_toggle_wishlist(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $category = Category::create([
            'name' => 'Laravel Projects',
            'slug' => 'laravel-projects',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Test Wishlist Project',
            'slug' => 'test-wishlist-project',
            'technology' => 'Laravel',
            'project_type' => 'Full-Stack Web App',
            'short_description' => 'Short desc',
            'description' => 'Full desc',
            'price' => 25.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => [],
            'status' => 'published',
        ]);

        // Add to wishlist
        $response = $this->actingAs($user)->post('/wishlist/toggle/' . $project->id);
        $response->assertRedirect();
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);

        // Access wishlist page
        $pageResponse = $this->actingAs($user)->get('/wishlist');
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('Test Wishlist Project');

        // Remove from wishlist
        $this->actingAs($user)->post('/wishlist/toggle/' . $project->id);
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $user->id,
            'project_id' => $project->id,
        ]);
    }

    public function test_user_can_view_order_history(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $category = Category::create([
            'name' => 'Flutter Apps',
            'slug' => 'flutter-apps',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Order History Test App',
            'slug' => 'order-history-test-app',
            'technology' => 'Flutter',
            'project_type' => 'Mobile App',
            'short_description' => 'Short desc',
            'description' => 'Full desc',
            'price' => 30.00,
            'thumbnail' => 'thumbnails/flutter.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/flutter.zip',
            'features' => [],
            'status' => 'published',
        ]);

        $order = Order::create([
            'order_number' => 'ORD-12345',
            'user_id' => $user->id,
            'total_amount' => 30.00,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'price' => 30.00,
        ]);

        $response = $this->actingAs($user)->get('/user/orders');
        $response->assertStatus(200);
        $response->assertSee('#ORD-12345');
        $response->assertSee('Order History Test App');
    }

    public function test_user_can_update_settings(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $response = $this->actingAs($user)->postJson('/settings', [
            'theme' => 'dark',
            'language' => 'hi',
            'email_notifications' => true,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'theme_preference' => 'dark',
            'language_preference' => 'hi',
            'email_notifications' => true,
        ]);
    }
}
