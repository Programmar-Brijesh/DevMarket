<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Inquiry;
use App\Models\InquiryMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportChatRealtimePollingTest extends TestCase
{
    use RefreshDatabase;

    public function test_unread_status_and_realtime_polling_with_red_dot_indicator(): void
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
            'subject'     => 'Real-time Chat Test Inquiry',
            'message'     => 'Hello seller, need help!',
            'status'      => 'open',
        ]);

        // Initially no unread messages from admin
        $response = $this->actingAs($user)->get(route('support.unread-status'));
        $response->assertStatus(200);
        $response->assertJson([
            'unread_count' => 0,
            'has_unread'   => false,
        ]);

        // Admin sends a reply
        InquiryMessage::create([
            'inquiry_id'  => $inquiry->id,
            'sender_type' => 'admin',
            'sender_id'   => $admin->id,
            'sender_name' => $admin->name,
            'message'     => 'Hello! I am here to assist you.',
            'is_read'     => false,
        ]);

        // Unread status now indicates unread message (triggers Red Dot)
        $response = $this->actingAs($user)->get(route('support.unread-status'));
        $response->assertStatus(200);
        $response->assertJson([
            'unread_count' => 1,
            'has_unread'   => true,
        ]);

        // Fetching messages via AJAX marks it as seen and clears red dot
        $fetchResponse = $this->actingAs($user)->get(route('support.fetch-messages', $inquiry->id));
        $fetchResponse->assertStatus(200);
        $fetchResponse->assertJsonFragment([
            'sender_name' => $admin->name,
            'message'     => 'Hello! I am here to assist you.',
        ]);

        // After fetching/seeing, unread status returns 0 and red dot turns off
        $response = $this->actingAs($user)->get(route('support.unread-status'));
        $response->assertStatus(200);
        $response->assertJson([
            'unread_count' => 0,
            'has_unread'   => false,
        ]);
    }
}
