<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_marketplace_page_can_be_rendered(): void
    {
        $category = Category::create([
            'name' => 'Laravel Projects',
            'slug' => 'laravel-projects',
        ]);

        Project::create([
            'category_id' => $category->id,
            'title' => 'Test Laravel SaaS',
            'slug' => 'test-laravel-saas',
            'technology' => 'Laravel, MySQL',
            'project_type' => 'Full-Stack Web App',
            'short_description' => 'Test short description',
            'description' => 'Test full description',
            'price' => 29.00,
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Feature 1'],
            'status' => 'published',
        ]);

        $response = $this->get('/marketplace');

        $response->assertStatus(200);
        $response->assertSee('Test Laravel SaaS');
    }

    public function test_project_detail_page_can_be_rendered(): void
    {
        $category = Category::create([
            'name' => 'Flutter Apps',
            'slug' => 'flutter-apps',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Test Flutter App',
            'slug' => 'test-flutter-app',
            'technology' => 'Flutter, Dart',
            'project_type' => 'Mobile App',
            'short_description' => 'Flutter test description',
            'description' => 'Flutter full description',
            'price' => 19.00,
            'thumbnail' => 'thumbnails/flutter.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/flutter.zip',
            'features' => ['Mobile UI'],
            'status' => 'published',
        ]);

        $response = $this->get('/projects/' . $project->slug);

        $response->assertStatus(200);
        $response->assertSee('Test Flutter App');
    }

    public function test_authenticated_user_can_complete_instant_checkout(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $category = Category::create([
            'name' => 'Python ML',
            'slug' => 'python-ml',
        ]);

        $project = Project::create([
            'category_id' => $category->id,
            'title' => 'Test Python AI Script',
            'slug' => 'test-python-ai-script',
            'technology' => 'Python, PyTorch',
            'project_type' => 'AI Model',
            'short_description' => 'AI model short desc',
            'description' => 'AI model full desc',
            'price' => 49.00,
            'thumbnail' => 'thumbnails/ai.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/ai.zip',
            'features' => ['FastAPI Backend'],
            'status' => 'published',
        ]);

        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('proof.jpg');

        $response = $this->actingAs($user)->post('/checkout/' . $project->slug, [
            'transaction_id' => 'UTR99887766',
            'payment_app' => 'UPI App',
            'payment_screenshot' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'payment_status' => 'pending',
        ]);
    }
}
