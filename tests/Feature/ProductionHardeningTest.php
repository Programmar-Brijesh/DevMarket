<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_unapproved_project_cannot_be_accessed_at_checkout()
    {
        $category = Category::create(['name' => 'Web Apps', 'slug' => 'web-apps']);
        $admin = Admin::create([
            'name' => 'Seller One',
            'username' => 'sellerone',
            'email' => 'seller1@example.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'admin_id' => $admin->id,
            'title' => 'Pending Project',
            'slug' => 'pending-project',
            'technology' => 'PHP',
            'project_type' => 'Full System',
            'short_description' => 'Short desc',
            'description' => 'Full description',
            'price' => 49.99,
            'thumbnail' => 'https://via.placeholder.com/300',
            'gallery_images' => [],
            'features' => ['Feature 1'],
            'project_file' => 'projects/pending-project.zip',
            'status' => 'published',
            'approval_status' => 'pending',
        ]);

        $user = User::factory()->create();

        // Direct GET checkout show must return 404 for unapproved project
        $response = $this->actingAs($user)->get(route('checkout.show', $project->slug));
        $response->assertStatus(404);

        // Direct POST checkout process must return 404 for unapproved project
        $postResponse = $this->actingAs($user)->post(route('checkout.process', $project->slug), [
            'transaction_id' => 'UTR123456789',
            'payment_app' => 'GPay',
            'payment_screenshot' => \Illuminate\Http\UploadedFile::fake()->image('proof.jpg'),
        ]);
        $postResponse->assertStatus(404);
    }

    public function test_suspended_seller_profile_returns_404()
    {
        $suspendedSeller = Admin::create([
            'name' => 'Suspended Seller',
            'username' => 'banned_seller',
            'email' => 'banned@example.com',
            'password' => bcrypt('password'),
            'status' => 'suspended',
        ]);

        $response = $this->get(route('seller.show', $suspendedSeller->id));
        $response->assertStatus(404);
    }

    public function test_download_preserves_dynamic_file_extension()
    {
        Storage::fake('private');

        $user = User::factory()->create();
        $category = Category::create(['name' => 'Mobile Apps', 'slug' => 'mobile-apps']);
        $admin = Admin::create([
            'name' => 'Seller Two',
            'username' => 'sellertwo',
            'email' => 'seller2@example.com',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'admin_id' => $admin->id,
            'title' => 'Flutter App Rar Archive',
            'slug' => 'flutter-app-rar',
            'technology' => 'Flutter',
            'project_type' => 'App',
            'short_description' => 'Desc',
            'description' => 'Full desc',
            'price' => 29.99,
            'thumbnail' => 'https://via.placeholder.com/300',
            'gallery_images' => [],
            'features' => ['Feature 1'],
            'project_file' => 'projects/flutter-app.rar',
            'status' => 'published',
            'approval_status' => 'approved',
        ]);

        Storage::disk('private')->put('projects/flutter-app.rar', 'dummy rar content');

        $order = Order::create([
            'order_number' => 'ORD-TEST1234',
            'user_id' => $user->id,
            'total_amount' => 29.99,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $orderItem = OrderItem::create([
            'order_id' => $order->id,
            'project_id' => $project->id,
            'price' => 29.99,
        ]);

        $response = $this->actingAs($user)->get(route('download.file', $orderItem->id));
        $response->assertStatus(200);
        $response->assertHeader('content-disposition', 'attachment; filename=flutter-app-rar-source-code.rar');
    }

    public function test_custom_403_view_renders_on_forbidden_access()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $inquiry = \App\Models\Inquiry::create([
            'sender_type' => 'user',
            'user_id' => $otherUser->id,
            'name' => $otherUser->name,
            'email' => $otherUser->email,
            'target_type' => 'superadmin',
            'subject' => 'Private Ticket',
            'message' => 'Help needed',
            'status' => 'open',
        ]);

        // Attempting to reply to another user's inquiry raises 403
        $response = $this->actingAs($user)->post(route('support.reply', $inquiry->id), [
            'message' => 'Sneaky reply',
        ]);

        $response->assertStatus(403);
    }
}
