<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Inquiry;
use App\Models\Project;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    /**
     * Display user support tickets page with 2-column chat hub.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Inquiry::with(['admin', 'project', 'messages'])
            ->where('user_id', $user->id)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->get();

        $selectedId = $request->input('inquiry', $inquiries->first()?->id);
        $selectedInquiry = $inquiries->firstWhere('id', $selectedId) ?? $inquiries->first();

        $sellers = Admin::where('status', 'active')->get();
        $projects = Project::where('status', 'published')->get();

        return view('user.support', compact('user', 'inquiries', 'selectedInquiry', 'sellers', 'projects'));
    }

    /**
     * Submit a support ticket to SuperAdmin or specific Seller Admin.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'target_type' => 'required|in:superadmin,admin',
            'admin_id'    => 'nullable|required_if:target_type,admin|exists:admins,id',
            'project_id'  => 'nullable|exists:projects,id',
            'subject'     => 'required|string|max:255',
            'message'     => 'required|string|max:3000',
        ]);

        $adminId = $validated['admin_id'] ?? null;
        if (!$adminId && !empty($validated['project_id'])) {
            $adminId = Project::find($validated['project_id'])?->admin_id;
        }

        $inquiry = Inquiry::create([
            'sender_type' => 'user',
            'user_id'     => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'target_type' => $validated['target_type'],
            'admin_id'    => $adminId,
            'project_id'  => $validated['project_id'] ?? null,
            'subject'     => $validated['subject'],
            'message'     => $validated['message'],
            'status'      => 'open',
        ]);

        if ($validated['target_type'] === 'admin' && !empty($validated['admin_id'])) {
            \App\Models\AppNotification::sendToAdmin(
                $validated['admin_id'],
                'New Customer Support Inquiry',
                "Buyer {$user->name} sent an inquiry: \"{$validated['subject']}\"",
                'info',
                route('admin.inquiries.show', $inquiry->id)
            );
        }

        return redirect()->route('support', ['inquiry' => $inquiry->id])
            ->with('success', 'Your support ticket has been submitted! Our team / seller will reply shortly.');
    }

    /**
     * Submit a customer reply/follow-up to an existing support ticket thread.
     */
    public function reply(Request $request, Inquiry $inquiry)
    {
        $user = auth()->user();

        if ($inquiry->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:3000',
        ]);

        \App\Models\InquiryMessage::create([
            'inquiry_id'  => $inquiry->id,
            'sender_type' => 'user',
            'sender_id'   => $user->id,
            'sender_name' => $user->name,
            'message'     => $validated['message'],
        ]);

        $inquiry->update([
            'status' => 'open',
        ]);

        if ($inquiry->target_type === 'admin' && $inquiry->admin_id) {
            \App\Models\AppNotification::sendToAdmin(
                $inquiry->admin_id,
                'Customer Replied to Ticket',
                "Buyer {$user->name} replied to inquiry: \"{$inquiry->subject}\"",
                'info',
                route('admin.inquiries.show', $inquiry->id)
            );
        }

        return redirect()->route('support', ['inquiry' => $inquiry->id])
            ->with('success', 'Your follow-up message has been added to the ticket thread!');
    }

    /**
     * Get unread support messages status for red dot indicator in header.
     */
    public function unreadStatus()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['unread_count' => 0, 'has_unread' => false]);
        }

        $unreadCount = \App\Models\InquiryMessage::whereHas('inquiry', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->where('sender_type', '!=', 'user')
          ->where('is_read', false)
          ->count();

        return response()->json([
            'unread_count' => $unreadCount,
            'has_unread'   => $unreadCount > 0,
        ]);
    }

    /**
     * Mark unread messages of a ticket thread as seen/read.
     */
    public function markSeen(Inquiry $inquiry)
    {
        $user = auth()->user();
        if ($inquiry->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        \App\Models\InquiryMessage::where('inquiry_id', $inquiry->id)
            ->where('sender_type', '!=', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Fetch conversation thread messages via AJAX for real-time polling.
     */
    public function fetchMessages(Inquiry $inquiry)
    {
        $user = auth()->user();
        if ($inquiry->user_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Mark incoming replies as read
        \App\Models\InquiryMessage::where('inquiry_id', $inquiry->id)
            ->where('sender_type', '!=', 'user')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $conversation = $inquiry->conversation->map(function ($msg) {
            return [
                'id'          => $msg->id,
                'sender_type' => $msg->sender_type,
                'sender_name' => $msg->sender_name,
                'message'     => $msg->message,
                'created_at'  => \Carbon\Carbon::parse($msg->created_at)->format('M d, h:i A'),
                'is_me'       => ($msg->sender_type === 'user'),
            ];
        });

        return response()->json([
            'success'      => true,
            'subject'      => $inquiry->subject,
            'status'       => $inquiry->status,
            'conversation' => $conversation,
        ]);
    }
}
