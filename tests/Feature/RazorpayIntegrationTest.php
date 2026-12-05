<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class RazorpayIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.razorpay.key_id', 'rzp_test_TXVCOMCMITPZsi');
        Config::set('services.razorpay.key_secret', 'dSfvB9Vez7SJmQq8Ky85UrnT');
    }

    private function createSampleProject(Category $category, array $attributes = []): Project
    {
        return Project::create(array_merge([
            'category_id'       => $category->id,
            'title'             => 'Test Sample Project',
            'slug'              => 'test-sample-project-' . uniqid(),
            'technology'        => 'Laravel, Vue',
            'project_type'      => 'Full-Stack Web App',
            'short_description' => 'Test project short description',
            'description'       => 'Test project detailed description',
            'price'             => 49.00,
            'thumbnail'         => 'thumbnails/test.jpg',
            'gallery_images'    => [],
            'project_file'      => 'projects/sample.zip',
            'features'          => ['Auth System', 'Admin Dashboard', 'Payment Gateway'],
            'status'            => 'published',
            'approval_status'   => 'approved',
        ], $attributes));
    }

    public function test_create_order_validates_minimum_amount(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        // Amount < 100 paise should fail validation
        $response = $this->actingAs($user)->postJson('/api/create-order', [
            'amount' => 50,
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'Amount must be at least 100 paise (₹1.00).',
        ]);
    }

    public function test_verify_payment_fails_on_signature_mismatch(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $category = Category::create([
            'name' => 'Laravel Apps',
            'slug' => 'laravel-apps',
        ]);

        $project = $this->createSampleProject($category, [
            'title' => 'Razorpay Test Project',
            'slug'  => 'razorpay-test-project',
            'price' => 49.00,
        ]);

        $response = $this->actingAs($user)->postJson('/api/verify-payment', [
            'razorpay_payment_id' => 'pay_fake123456',
            'razorpay_order_id'   => 'order_fake987654',
            'razorpay_signature'  => 'invalid_signature_hash_value',
            'slug'                => $project->slug,
        ]);

        $response->assertStatus(400);
        $response->assertJson([
            'success' => false,
            'message' => 'Invalid payment signature. Payment could not be verified.',
        ]);

        $this->assertDatabaseMissing('orders', [
            'transaction_id' => 'pay_fake123456',
            'payment_status' => 'paid',
        ]);
    }

    public function test_verify_payment_succeeds_with_valid_signature_and_unlocks_download(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $category = Category::create([
            'name' => 'Web Apps',
            'slug' => 'web-apps',
        ]);

        $project = $this->createSampleProject($category, [
            'title' => 'Complete Ecommerce SaaS',
            'slug'  => 'complete-ecommerce-saas',
            'price' => 99.00,
        ]);

        $paymentId = 'pay_test_99887766';
        $orderId = 'order_test_11223344';
        $keySecret = config('services.razorpay.key_secret');

        // Generate authentic HMAC SHA256 signature
        $validSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);

        $response = $this->actingAs($user)->postJson('/checkout/razorpay/verify', [
            'razorpay_payment_id' => $paymentId,
            'razorpay_order_id'   => $orderId,
            'razorpay_signature'  => $validSignature,
            'slug'                => $project->slug,
            'project_id'          => $project->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Payment verified successfully! Your download is now available.',
        ]);

        // Verify order created as Paid
        $this->assertDatabaseHas('orders', [
            'user_id'        => $user->id,
            'payment_method' => 'razorpay',
            'payment_status' => 'paid',
            'transaction_id' => $paymentId,
        ]);

        $order = Order::where('transaction_id', $paymentId)->first();
        $this->assertNotNull($order);
        $orderItem = $order->items->first();
        $this->assertNotNull($orderItem);

        // Verify download access is unlocked for buyer
        $downloadResponse = $this->actingAs($user)->get(route('download.file', $orderItem->id));
        $downloadResponse->assertStatus(200);
    }
}
