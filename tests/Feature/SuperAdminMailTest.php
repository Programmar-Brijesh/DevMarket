<?php

namespace Tests\Feature;

use App\Mail\OrderReceiptMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SuperAdminMailTest extends TestCase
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

    public function test_superadmin_can_access_mail_settings(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->get(route('superadmin.mail-settings.index'));
        $response->assertStatus(200);
        $response->assertSee('SMTP Email Credentials');
    }

    public function test_superadmin_can_update_mail_settings(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')->put(route('superadmin.mail-settings.update'), [
            'mail_mailer'       => 'smtp',
            'mail_host'         => 'smtp.mailtrap.io',
            'mail_port'         => 2525,
            'mail_username'     => 'testuser',
            'mail_password'     => 'testpass',
            'mail_encryption'   => 'tls',
            'mail_from_address' => 'noreply@projecthub.com',
            'mail_from_name'    => 'ProjectHub Store',
        ]);

        $response->assertRedirect(route('superadmin.mail-settings.index'));
        $this->assertDatabaseHas('settings', ['key' => 'mail_host', 'value' => 'smtp.mailtrap.io']);
    }

    public function test_checkout_dispatches_order_receipt_email(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $category = \App\Models\Category::create(['name' => 'Web Scripts', 'slug' => 'web-scripts']);
        $project = Project::create([
            'title' => 'Sample E-commerce Script',
            'slug' => 'sample-ecommerce-script',
            'category_id' => $category->id,
            'technology' => 'PHP / Laravel',
            'project_type' => 'script',
            'short_description' => 'Sample description',
            'description' => 'Full description',
            'thumbnail' => 'thumbnails/test.jpg',
            'gallery_images' => [],
            'project_file' => 'projects/test.zip',
            'features' => ['Feature 1'],
            'price' => 49.99,
            'status' => 'published',
        ]);

        \Illuminate\Support\Facades\Storage::fake('public');
        $file = \Illuminate\Http\UploadedFile::fake()->image('proof.jpg');

        $response = $this->actingAs($user)->post(route('checkout.process', $project->slug), [
            'transaction_id'     => 'UTR11223344',
            'payment_app'        => 'Google Pay',
            'payment_screenshot' => $file,
        ]);

        $response->assertStatus(302);
        Mail::assertSent(OrderReceiptMail::class);
    }
}
