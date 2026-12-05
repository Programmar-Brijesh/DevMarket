<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Inquiry;
use App\Models\InquiryMessage;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportTicketChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_3party_conversation_and_message_preservation(): void
    {
        $user = User::factory()->create();
        $admin = Admin::factory()->create(['status' => 'active']);

        // 1. User raises ticket to Seller
        $response = $this->actingAs($user)->post(route('support.store'), [
            'target_type' => 'admin',
            'admin_id'    => $admin->id,
            'subject'     => 'Need installation assistance',
            'message'     => '1st Message: How do I run migrations?',
        ]);

        $inquiry = Inquiry::first();
        $response->assertRedirect(route('support', ['inquiry' => $inquiry->id]));

        // 2. Seller replies to ticket
        $this->actingAs($admin, 'admin')->post(route('admin.inquiries.reply', $inquiry->id), [
            'reply' => '2nd Message: Run php artisan migrate.',
        ]);

        // 3. User sends follow-up reply
        $this->actingAs($user)->post(route('support.reply', $inquiry->id), [
            'message' => '3rd Message: Got it, thanks!',
        ]);

        // 4. SuperAdmin intervenes
        $superadmin = SuperAdmin::create([
            'name'     => 'Super Admin',
            'username' => 'superadmin',
            'email'    => 'super@hub.com',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($superadmin, 'superadmin')->post(route('superadmin.inquiries.reply', $inquiry->id), [
            'reply' => '4th Message: SuperAdmin Audit verified.',
        ]);

        // VERIFY: All 4 messages are preserved in chronological order in conversation
        $conversation = $inquiry->fresh()->conversation;

        $this->assertCount(4, $conversation);
        $this->assertEquals('1st Message: How do I run migrations?', $conversation[0]->message);
        $this->assertEquals('2nd Message: Run php artisan migrate.', $conversation[1]->message);
        $this->assertEquals('3rd Message: Got it, thanks!', $conversation[2]->message);
        $this->assertEquals('4th Message: SuperAdmin Audit verified.', $conversation[3]->message);
    }

    public function test_seller_admin_can_access_chat_hub(): void
    {
        $user = User::factory()->create();
        $admin = Admin::factory()->create(['status' => 'active']);

        $inquiry = Inquiry::create([
            'sender_type' => 'user',
            'user_id'     => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'target_type' => 'admin',
            'admin_id'    => $admin->id,
            'subject'     => 'Question about FastAPI Script',
            'message'     => 'Can you clarify installation steps?',
            'status'      => 'open',
        ]);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.inquiries.index', ['inquiry' => $inquiry->id]));
        $response->assertStatus(200);
        $response->assertSee('Can you clarify installation steps?');

        $replyResponse = $this->actingAs($admin, 'admin')->post(route('admin.inquiries.reply', $inquiry->id), [
            'reply' => 'Sure! Here are the setup instructions.',
        ]);

        $replyResponse->assertRedirect(route('admin.inquiries.index', ['inquiry' => $inquiry->id]));
        $this->assertDatabaseHas('inquiry_messages', [
            'inquiry_id'  => $inquiry->id,
            'sender_type' => 'admin',
            'sender_id'   => $admin->id,
            'message'     => 'Sure! Here are the setup instructions.',
        ]);
    }
}
