<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class SuperAdminInquiryController extends Controller
{
    /**
     * Display all platform inquiries across users, sellers, and superadmin in Chat Workspace.
     */
    public function index(Request $request)
    {
        $query = Inquiry::with(['user', 'admin', 'project', 'messages'])->latest();

        $target = $request->get('target', 'all');

        if ($target === 'superadmin') {
            $query->where('target_type', 'superadmin');
        } elseif ($target === 'seller') {
            $query->where('target_type', 'admin');
        }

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

        $totalCount      = Inquiry::count();
        $superadminCount = Inquiry::where('target_type', 'superadmin')->count();
        $sellerCount     = Inquiry::where('target_type', 'admin')->count();
        $openCount       = Inquiry::where('status', 'open')->count();

        return view('superadmin.inquiries.index', compact(
            'inquiries',
            'selectedInquiry',
            'target',
            'totalCount',
            'superadminCount',
            'sellerCount',
            'openCount'
        ));
    }

    /**
     * Display master inquiry details (Redirects to Chat Hub).
     */
    public function show(Inquiry $inquiry)
    {
        return redirect()->route('superadmin.inquiries.index', ['inquiry' => $inquiry->id]);
    }

    /**
     * SuperAdmin reply to any inquiry.
     */
    public function reply(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'reply' => 'required|string|max:3000',
        ]);

        $superadmin = auth('superadmin')->user();

        \App\Models\InquiryMessage::create([
            'inquiry_id'  => $inquiry->id,
            'sender_type' => 'superadmin',
            'sender_id'   => $superadmin ? $superadmin->id : null,
            'sender_name' => $superadmin ? $superadmin->name : 'SuperAdmin Support',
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
                'Master Platform Support Replied',
                "SuperAdmin replied to inquiry: \"{$inquiry->subject}\"",
                'success',
                route('support', ['inquiry' => $inquiry->id])
            );
        }

        return redirect()->route('superadmin.inquiries.index', ['inquiry' => $inquiry->id])
            ->with('success', 'Master reply submitted successfully!');
    }
}
