<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class AdminInquiryController extends Controller
{
    /**
     * Display seller customer inquiries in 2-column Chat Hub.
     */
    public function index(Request $request)
    {
        $adminId = auth('admin')->id();

        $query = Inquiry::where(function ($q) use ($adminId) {
            $q->where('admin_id', $adminId)
              ->orWhereHas('project', function ($pq) use ($adminId) {
                  $pq->where('admin_id', $adminId);
              });
        })
        ->with(['user', 'project', 'messages'])
        ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->get();

        $selectedId = $request->input('inquiry', $inquiries->first()?->id);
        $selectedInquiry = $inquiries->firstWhere('id', $selectedId) ?? $inquiries->first();

        return view('admin.inquiries.index', compact('inquiries', 'selectedInquiry'));
    }

    /**
     * Show seller inquiry details (Redirects to Chat Hub).
     */
    public function show(Inquiry $inquiry)
    {
        $adminId = auth('admin')->id();

        if ($inquiry->admin_id !== $adminId && optional($inquiry->project)->admin_id !== $adminId) {
            abort(403, 'Unauthorized access to customer inquiry.');
        }

        return redirect()->route('admin.inquiries.index', ['inquiry' => $inquiry->id]);
    }

    /**
     * Submit seller reply to customer.
     */
    public function reply(Request $request, Inquiry $inquiry)
    {
        $adminId = auth('admin')->id();

        if ($inquiry->admin_id !== $adminId && optional($inquiry->project)->admin_id !== $adminId) {
            abort(403, 'Unauthorized access to customer inquiry.');
        }

        $request->validate([
            'reply' => 'required|string|max:3000',
        ]);

        $admin = auth('admin')->user();

        \App\Models\InquiryMessage::create([
            'inquiry_id'  => $inquiry->id,
            'sender_type' => 'admin',
            'sender_id'   => $admin->id,
            'sender_name' => $admin->name,
            'message'     => $request->input('reply'),
        ]);

        $inquiry->update([
            'reply'      => $request->input('reply'),
            'status'     => 'replied',
            'replied_at' => now(),
        ]);

        if ($inquiry->user_id) {
            \App\Models\AppNotification::sendToUser(
                $inquiry->user_id,
                'Support Ticket Replied',
                "Seller replied to your inquiry: \"{$inquiry->subject}\"",
                'success',
                route('support', ['inquiry' => $inquiry->id])
            );
        }

        return redirect()->route('admin.inquiries.index', ['inquiry' => $inquiry->id])
            ->with('success', 'Reply submitted successfully! The customer has been notified.');
    }
}
