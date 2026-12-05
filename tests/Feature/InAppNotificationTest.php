<?php

namespace Tests\Feature;

use App\Mail\WelcomeUserMail;
use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InAppNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_user_can_view_notifications_inbox(): void
    {
        AppNotification::send($this->user->id, 'Welcome Alert', 'Welcome to ProjectHub Marketplace');

        $response = $this->actingAs($this->user)->get(route('notifications.index'));
        $response->assertStatus(200);
        $response->assertSee('Notifications Inbox');
        $response->assertSee('Welcome Alert');
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $notif = AppNotification::send($this->user->id, 'Security Warning', 'Password changed');

        $response = $this->actingAs($this->user)->post(route('notifications.read', $notif->id));
        $response->assertStatus(302);

        $this->assertNotNull($notif->fresh()->read_at);
    }

    public function test_order_checkout_creates_in_app_notification(): void
    {
        Mail::fake();

        $category = Category::create(['name' => 'Web Scripts', 'slug' => 'web-scripts']);
        $project = Project::create([
            'title' => 'E-Commerce SaaS Kit',
            'slug' => 'ecommerce-saas-kit',
            'category_id' => $category->id,
            'technology' => 'PHP / Laravel',
            'project_type' => 'Full-Stack App',
            'short_description' => 'SaaS Kit',
            'description' => 'Full SaaS Kit',
            'thumbnail' => 'thumbnails/saas.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/saas.zip',
            'features' => ['Auth'],
            'price' => 99.00,
            'status' => 'published',
        ]);

        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('proof.jpg');

        $response = $this->actingAs($this->user)->post(route('checkout.process', $project->slug), [
            'transaction_id'     => 'UTR12345678',
            'payment_app'        => 'Google Pay',
            'payment_screenshot' => $file,
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->user->id,
            'type'    => 'info',
        ]);
    }
}
